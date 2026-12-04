<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['user_id', 'title', 'date', 'time', 'end_time', 'description'];

    protected $casts = [
        'date' => 'date',
        'done_at' => 'datetime',
    ];

    public function getDeadlineAttribute(): Carbon
    {
        $day = $this->date->copy()->startOfDay();
        if (! $this->time) {
            return $day->endOfDay();
        }
        $start = $this->toMinutes($this->time);
        $end   = $this->end_time ? $this->toMinutes($this->end_time) : $start + 60;
        if ($end <= $start) {
            $end = $start + 60;
        }
        return $day->addMinutes(min($end, 1440));
    }

    public function getIsDoneAttribute(): bool
    {
        return $this->done_at !== null;
    }

    public function getIsOverdueAttribute(): bool
    {
        return ! $this->is_done && $this->deadline->isPast();
    }

    private function toMinutes(string $time): int
    {
        [$h, $m] = array_map('intval', explode(':', $time));
        return $h * 60 + $m;
    }
}