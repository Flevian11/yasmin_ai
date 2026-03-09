<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermsAcceptance extends Model
{
    protected $fillable = [
        'user_id',
        'terms_version',
        'accepted_at',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'accepted_at' => 'datetime',
    ];
}