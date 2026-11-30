<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['user_id', 'title', 'date', 'time', 'end_time', 'description'];

    protected $casts = [
        'date' => 'date',
    ];
}