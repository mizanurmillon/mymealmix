<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealPlanDay extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'meal_id' => 'integer',
        'meal_plan_id' => 'integer',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function mealPlan()
    {
        return $this->belongsTo(MealPlan::class);
    }

    public function meal()
    {
        return $this->belongsTo(Meal::class);
    }
}
