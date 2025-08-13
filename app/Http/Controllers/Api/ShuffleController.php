<?php

namespace App\Http\Controllers\Api;

use App\Models\Meal;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ShuffleController extends Controller
{
    use ApiResponse;
    
    public function shuffleMeals()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], "User Not Found", 404);
        }

        $meals = Meal::with('protein', 'days')->where('user_id', $user->id)->get();

        $shuffledMeals = $meals->shuffle();

        return $this->success($shuffledMeals, "Meals Shuffled Successfully", 200);
    }
}
