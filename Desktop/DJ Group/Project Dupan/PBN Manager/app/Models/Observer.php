<?php

namespace App\Models;

use App\Models\Task;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Observer extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = [];

    /**
     * Get tasks relationship
     *
     * @return HasMany
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function trigger()
    {
        $totalComplete = 0;

        foreach ($this->tasks as $task) {
            if ($task->isCompleted()) {
                $totalComplete++;
            }
        }

        if ($totalComplete == $this->total) {
            $this->observer::complete($this);
        }
    }
}
