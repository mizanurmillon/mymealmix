<?php

namespace App\Http\Controllers\Api;

use App\Models\Meal;
use App\Models\MealPlan;
use App\Models\MealPlanDay;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ShuffleController extends Controller
{
    use ApiResponse;

    public function generatePlan()
    {
        $user = Auth::user();
        $flag = true;

        // ---------- Step 1: Basic Validation ----------
        $meals = Meal::where('user_id', $user->id)->get();

        if ($meals->count() < 7) {
            return $this->error(['flag' => false], "Not enough meals available. Minimum 7 meals required.", 200);
        }

        // ---------- Step 2: Determine next shuffle number ----------
        $latestPlan = MealPlan::where('user_id', $user->id)->latest('shuffle_number')->first();
        $nextShuffleNumber = $latestPlan ? $latestPlan->shuffle_number + 1 : 1;

        // ---------- Step 3: Get meals used in last 4 weeks (Rule 4.1–4.3) ----------
        $recentMealIds = MealPlanDay::whereHas('mealPlan', function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->where('week_start_date', '>=', now()->subWeeks(4)->startOfWeek());
        })->pluck('meal_id')->toArray();

        // ---------- Step 4: Filter out meals used in last 4 weeks ----------
        $availableMeals = $meals->whereNotIn('id', $recentMealIds);

        // If less than 7 meals remain, relax the rule (Case B)
        if ($availableMeals->count() < 7) {
            $availableMeals = $meals; // fallback to full list
        }

        // ---------- Step 5: Create new meal plan ----------
        $mealPlan = MealPlan::create([
            'user_id' => $user->id,
            'week_start_date' => now()->startOfWeek(),
            'shuffle_number' => $nextShuffleNumber,
        ]);

        // ---------- Step 6: Shuffle Meals ----------
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $assignedMeals = [];

        // Group meals by protein_type for adjacency rules
        $groupedMeals = $availableMeals->groupBy('protein_id');

        // Check how many unique proteins exist
        $uniqueProteinCount = $groupedMeals->count();

        if ($uniqueProteinCount === 1) {
            // ---------- Case: Single Protein (Rule 2) ----------
            $shuffled = $availableMeals->shuffle()->take(7);
        } else {
            // ---------- Case: Multiple Proteins (Rule 3) ----------
            $shuffled = $this->interleaveMeals($groupedMeals, 7);
        }

        // ---------- Step 7: Save to MealPlanDay ----------
        foreach ($days as $index => $day) {
            $meal = $shuffled[$index] ?? null;
            if (!$meal) continue;

            MealPlanDay::create([
                'meal_plan_id' => $mealPlan->id,
                'meal_id' => $meal->id,
                'day' => $day
            ]);

            $assignedMeals[] = $meal->id;
        }

        return $this->success([
            'plan' => $mealPlan->load('days.meal.protein'),
            'flag' => $flag
        ], "Weekly meal plan generated successfully", 200);
    }

    private function interleaveMeals($groupedMeals, $limit = 7)
    {
        $result = collect();
        $proteinQueues = [];

        // Convert grouped meals into queues
        foreach ($groupedMeals as $proteinId => $meals) {
            $proteinQueues[$proteinId] = $meals->shuffle()->values();
        }

        // Flatten all protein IDs sorted by how many meals they have (largest first)
        $sortedProteinIds = collect($proteinQueues)->sortByDesc(fn($q) => $q->count())->keys();

        while ($result->count() < $limit) {
            foreach ($sortedProteinIds as $pid) {
                if ($result->count() >= $limit) break;

                if (isset($proteinQueues[$pid]) && $proteinQueues[$pid]->isNotEmpty()) {
                    // Avoid same protein twice in a row
                    if ($result->isNotEmpty() && $result->last()->protein_id == $pid) {
                        continue; // skip this round to avoid adjacency
                    }

                    $result->push($proteinQueues[$pid]->shift());
                }
            }

            // Check if still missing meals — fallback if needed
            if ($result->count() < $limit) {
                foreach ($sortedProteinIds as $pid) {
                    if ($result->count() >= $limit) break;
                    if (isset($proteinQueues[$pid]) && $proteinQueues[$pid]->isNotEmpty()) {
                        $result->push($proteinQueues[$pid]->shift());
                    }
                }
            }

            // Stop when all queues are empty
            if (collect($proteinQueues)->flatten()->isEmpty()) break;
        }

        return $result->take($limit)->values();
    }
}
