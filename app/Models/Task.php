<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'command',
        'frequency',
        'schedule_expression',
        'last_run_at'
    ];

    protected $casts = [
        'last_run_at' => 'datetime',
    ];

    /**
     * Basic isDue check for scaffold.
     * Replace with cron-expression parsing for production.
     */
    public function isDue(): bool
    {
        if (!$this->schedule_expression) {
            return false;
        }

        // For scaffold: any non-manual frequency is considered due.
        return $this->frequency !== 'manual';
    }
}
