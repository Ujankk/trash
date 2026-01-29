<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\UserTask;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function userTasks(): HasMany
    {
        return $this->hasMany(UserTask::class);
    }

    public function getUnreadTask()
    {
        return Task::whereNotIn('id', function($query) {
            $query->select('task_id')->from('user_tasks')->where('user_id', $this->id);
        });
    }

    public function getUnreadTaskCount(): int
    {
        return Task::whereNotIn('id', function($query) {
            $query->select('task_id')->from('user_tasks')->where('user_id', $this->id);
        })->count();
    }

    public function getLatestTask()
    {
        return $this->userTasks()->latest()->limit(10)->get();
    }

    public function readTask(Task $task)
    {
        $this->userTasks()->updateOrCreate([
            'task_id' => $task->id,
            'user_id' => $this->id
        ]);
    }
}
