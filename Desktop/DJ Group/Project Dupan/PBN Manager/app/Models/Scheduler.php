<?php

namespace App\Models;

use App\Enums\SchedulerStatusEnum;
use App\Models\Post;
use App\Models\Website;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Scheduler extends Model
{
    use HasFactory, HasUuids;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        // static::created(function (Scheduler $scheduler) {
        //     $scheduler->post->trigger();
        // });

        // static::updated(function (Scheduler $scheduler) {
        //     $scheduler->post->trigger();
        // });

        // static::deleted(function (Scheduler $scheduler) {
        //     $scheduler->post->trigger();
        // });
    }

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = [];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'website_ids' => 'array',
    ];

    /**
     * Get post relationship
     *
     * @return BelongsTo
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Get first website (for backward compatibility)
     *
     * @return Website|null
     */
    public function website()
    {
        if (!$this->website_ids || empty($this->website_ids)) {
            return null;
        }
        return Website::find($this->website_ids[0]);
    }

    /**
     * Get multiple websites
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function websites()
    {
        // Jika website_ids null atau kosong, return empty collection
        if (!$this->website_ids || (is_array($this->website_ids) && empty($this->website_ids))) {
            return collect([]);
        }
        
        // Pastikan website_ids adalah array
        $ids = is_array($this->website_ids) ? $this->website_ids : [$this->website_ids];
        
        // Filter ID yang valid (bukan null atau empty)
        $ids = array_filter($ids, function($id) {
            return !empty($id);
        });
        
        if (empty($ids)) {
            return collect([]);
        }
        
        return Website::whereIn('id', $ids)->get();
    }

    public function scopeIdle(Builder $query): Builder
    {
        return $query->where('schedulers.status', SchedulerStatusEnum::IDLE->value);
    }

    /**
     * Scope with status IDLE or RUNNING
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeUncompleted(Builder $query): Builder
    {
        return $query->where(function($q) {
            $q->where('schedulers.status', SchedulerStatusEnum::IDLE->value)
              ->orWhere('schedulers.status', SchedulerStatusEnum::RUNNING->value);
        });
    }

    public function scopeAvailable(Builder $query)
    {
        return $query->where('schedulers.status', SchedulerStatusEnum::IDLE->value);
    }

    public function setAsIdle(): void
    {
        $this->status = SchedulerStatusEnum::IDLE->value;
        $this->save();
    }

    public function setAsRunning(): void
    {
        $this->status = SchedulerStatusEnum::RUNNING->value;
        $this->save();
    }

    public function setAsCompleted(): void
    {
        $this->status = SchedulerStatusEnum::COMPLETED->value;
        $this->completed_at = now();
        $this->save();
    }

    public function isIdle(): bool
    {
        return $this->status == SchedulerStatusEnum::IDLE->value;
    }

    public function isRunning(): bool
    {
        return $this->status == SchedulerStatusEnum::RUNNING->value;
    }

    public function isCompleted(): bool
    {
        return $this->status == SchedulerStatusEnum::COMPLETED->value;
    }
}
