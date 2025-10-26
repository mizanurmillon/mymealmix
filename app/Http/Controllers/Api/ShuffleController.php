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

        // ---------- Step 3: Get meals used in last 4 weeks ----------
        $recentMealIds = MealPlanDay::whereHas('mealPlan', function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->where('week_start_date', '>=', now()->subWeeks(4)->startOfWeek());
        })->pluck('meal_id')->toArray();

        $availableMeals = $meals->whereNotIn('id', $recentMealIds);
        if ($availableMeals->count() < 7) {
            $availableMeals = $meals; // fallback
        }

        // ---------- Step 4: Create new meal plan ----------
        $mealPlan = MealPlan::create([
            'user_id' => $user->id,
            'week_start_date' => now()->startOfWeek(),
            'shuffle_number' => $nextShuffleNumber,
        ]);

        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $assignedMeals = [];

        // Day Type Map
        $dayTypeMap = [
            'Sunday' => ['All Days', 'Sunday to Thursday', 'Friday to Saturday'],
            'Monday' => ['All Days', 'Sunday to Thursday'],
            'Tuesday' => ['All Days', 'Sunday to Thursday'],
            'Wednesday' => ['All Days', 'Sunday to Thursday'],
            'Thursday' => ['All Days', 'Sunday to Thursday'],
            'Friday' => ['All Days', 'Friday to Saturday'],
            'Saturday' => ['All Days', 'Friday to Saturday'],
        ];

        // ---------- Step 5: Shuffle Meals ----------
        $groupedMeals = $availableMeals->groupBy('protein_id');
        $uniqueProteinCount = $groupedMeals->count();

        if ($uniqueProteinCount === 1) {
            $shuffled = $availableMeals->shuffle()->values();
        } else {
            $shuffled = $this->interleaveMeals($groupedMeals, 7);
        }

        // ---------- Step 6: Assign Meals per Day ----------
        foreach ($days as $day) {
            // Filter by day_type
            $mealsForToday = $shuffled->filter(function ($meal) use ($day, $dayTypeMap) {
                return in_array($meal->day_type, $dayTypeMap[$day]);
            });

            $meal = $mealsForToday->first();
            if (!$meal) continue;

            MealPlanDay::create([
                'meal_plan_id' => $mealPlan->id,
                'meal_id' => $meal->id,
                'day' => $day
            ]);

            $assignedMeals[] = $meal->id;

            // Remove from shuffled to avoid repeat in same week
            $shuffled = $shuffled->reject(fn($m) => $m->id == $meal->id)->values();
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
