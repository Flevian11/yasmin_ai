<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardingProfile extends Model
{
    protected $fillable = [
        'user_id',
        'purpose',
        'tone',
        'detail_level',
        'language',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}