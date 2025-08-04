<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealDay extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'meal_id' => 'integer',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
