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

        // // ---- Step 0: Prevent multiple shuffles in same week ----
        // $existingPlan = MealPlan::where('user_id', $user->id)
        //     ->where('week_start_date', now()->startOfWeek())
        //     ->first();

        // if ($existingPlan) {
        //     return $this->error([], "Weekly meal plan already exists for this week", 200);
        // }
        $flag = true;

        $meals = Meal::where('user_id', $user->id)->get();
        if ($meals->count() < 7) {
            return $this->error(['flag' => false], "Not enough meals available. Minimum 7 meals required.", 200);
        }

        $requiredMeals = $this->calculateMinimumMeals();
        if ($meals->count() < $requiredMeals) {
            return $this->error(['flag' => false], "Not enough meals available. Minimum $requiredMeals meals required.", 200);
        }

        // ---- Step 1: Determine next shuffle number ----
        $latestPlan = MealPlan::where('user_id', $user->id)->latest('shuffle_number')->first();

        $nextShuffleNumber = $latestPlan ? $latestPlan->shuffle_number + 1 : 1;
        // dd($latestPlan->shuffle_number);
        // dd($nextShuffleNumber);

        $shuffle_number = $latestPlan ? $latestPlan->shuffle_number + 1 : 1;

        // return $shuffle_number;
        
        // ---- Step 2: Get meals from first shuffle to avoid repetition ----
        $firstShuffleMealIds = [];
        if ($nextShuffleNumber > $shuffle_number) {
            
            $firstPlan = MealPlan::where('user_id', $user->id)
                ->where('shuffle_number', $shuffle_number)
                ->first();

            return $firstPlan;
            
            if ($firstPlan) {
                $firstShuffleMealIds = $firstPlan->days()->pluck('meal_id')->toArray();
            }
        }
        
        // ---- Step 3: Filter meals for this shuffle ----
        $availableMeals = $meals;
        if (!empty($firstShuffleMealIds)) {
            $availableMeals = $meals->whereNotIn('id', $firstShuffleMealIds);
        }
        
        // Check if enough meals are left for this shuffle
        if ($availableMeals->count() < 7) {
            return $this->error(['flag' => false], "Not enough meals available for this shuffle without repeating first shuffle meals.", 200);
        }

        // ---- Step 4: Create a new Meal Plan ----
        $mealPlan = MealPlan::create([
            'user_id' => $user->id,
            'week_start_date' => now()->startOfWeek(),
            'shuffle_number' => $nextShuffleNumber,
        ]);

        // ---- Step 5: Assign Meals ----
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $assignedMeals = [];
        $usedProteins = [];

        foreach ($days as $day) {
            $meal = $this->pickValidMeal($availableMeals, $assignedMeals, $usedProteins, $user->id);

            if (!$meal) {
                $mealPlan->delete();
                return $this->error(['flag' => false], "Not enough meals available for this shuffle without repeating first shuffle meals.", 200);
            }
            
            MealPlanDay::create([
                'meal_plan_id' => $mealPlan->id,
                'meal_id' => $meal?->id,
                'day' => $day
            ]);

            if ($meal) {
                $assignedMeals[] = $meal->id;
                $usedProteins[] = $meal->protein_id;
            }
        }

        return $this->success(['plan' => $mealPlan->load('days.meal.protein'), 'flag' => $flag], "Weekly meal plan generated successfully", 200);
    }

    // Calculate Minimum Meals Required
    private function calculateMinimumMeals()
    {
        // Example logic: 7 days, at least 5 different proteins
        return 7; // later you can make this dynamic
    }

    private function pickValidMeal($meals, $assignedMeals, $usedProteins, $userId)
    {
        // 1. Find meals used in last 4 weeks (prevent repeat too soon)
        $recentMeals = MealPlanDay::whereHas('mealPlan', function ($q) use ($userId) {
            $q->where('user_id', $userId)
                ->where('week_start_date', '>=', now()->subWeeks(4)->startOfWeek());
        })->pluck('meal_id')->toArray();

        $validMeals = $meals->filter(function ($meal) use ($assignedMeals, $usedProteins, $recentMeals) {
            // Rule 1: No duplicate meals in same week
            if (in_array($meal->id, $assignedMeals)) {
                return false;
            }
            // Rule 2: No duplicate proteins in same week
            if (in_array($meal->protein_id, $usedProteins)) {
                return false;
            }
            // Rule 3: Not used in last 4 weeks
            if (in_array($meal->id, $recentMeals)) {
                return false;
            }
            return true;
        });

        if ($validMeals->isEmpty()) {
            return null; // blank slot if no valid meal
        }

        return $validMeals->random();
    }
}
