<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'protein_id' => 'integer',  
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function protein()
    {
        return $this->belongsTo(Protein::class);
    }

    public function days()
    {
        return $this->hasMany(mealDay::class);
    }
}
