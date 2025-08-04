<?php

namespace App\Http\Controllers\Api;

use App\Models\Meal;
use App\Models\MealDay;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class MealController extends Controller
{
    use ApiResponse;

    public function getMeals()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], "User Not Found", 404);
        }

        $meals = Meal::with('protein', 'days')->where('user_id', $user->id)->get();

        // Collect all assigned days from meals
        $assignedDays = [];
        foreach ($meals as $meal) {
            foreach ($meal->days as $day) {
                $assignedDays[] = $day->day;
            }
        }

        $assignedDays = array_unique($assignedDays);

        // 7 expected days
        $expectedDays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        $missingDays = array_diff($expectedDays, $assignedDays);

        $allDaysCovered = count($missingDays) === 0;

        return $this->success([
            'meals' => $meals,
            'all_days_covered' => $allDaysCovered,
            'missing_days' => $missingDays,
        ], "Meals Fetched Successfully", 200);

        
        // if (!$allDaysCovered) {
        //             return $this->error([], "All days not covered", 400);
        //         }

        //         return $this->success($meals, "Meals Fetched Successfully", 200);
        //     }
    }


    public function storeMeal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'protein_id' => 'required|exists:proteins,id',
            'name' => 'required|string|max:255',
            'day_type' => 'required|string|in:All Days,Sunday to Thursday,Friday to Saturday',
            'note' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 400);
        }

        $user = auth()->user();

        if (!$user) {
            return $this->error([], "User Not Found", 404);
        }

        if (Meal::where('user_id', $user->id)->where('name', $request->input('name'))->where('protein_id', $request->input('protein_id'))->exists()) {
            return $this->error([], "Meal Already Exists", 400);
        }

        $meal = new Meal();
        $meal->user_id = $user->id;
        $meal->protein_id = $request->input('protein_id');
        $meal->name = $request->input('name');
        $meal->day_type = $request->input('day_type');

        $note = $request->input('note');

        if (Str::startsWith($note, ['http://', 'https://', 'www.']) || Str::endsWith($note, ['.com'])) {
            $meal->link = $note;
            $meal->note_type = 'link';
        } else {
            $meal->note = $note;
            $meal->note_type = 'text';
        }

        $meal->save();

        $dayType = $request->input('day_type');
        $mealId = $meal->id;

        if ($dayType == 'Sunday to Thursday') {
            $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'];
        } elseif ($dayType == 'Friday to Saturday') {
            $days = ['Friday', 'Saturday'];
        } else {
            $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        }

        foreach ($days as $day) {
            MealDay::create([
                'meal_id' => $mealId,
                'day' => $day
            ]);
        }

        if (!$meal) {
            return $this->error([], "Meal Not Created", 400);
        }

        $meal->load('days');
        return $this->success($meal, "Meal Created Successfully", 201);
    }
}
