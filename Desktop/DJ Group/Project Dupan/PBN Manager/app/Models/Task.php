<?php

namespace App\Models;

use App\Models\Observer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Kastanaz\Lutility\Enums\ProgressStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory, HasUuids;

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
        'property' => 'array',
        'response' => 'array',
    ];

    /**
     * Generate task
     *
     * @param string $name
     * @param string $task
     * @param array $property
     * @param string $modelTypeNamepace
     * @param string $modelTypeId
     * @param string|null $observerId
     * @return self
     */
    public static function generate(string $name, string $task, array $property, string $modelTypeNamepace, string $modelTypeId, $observerId = null, $callback = null, $userId = null): self
    {
        return self::create([
            'name' => $name,
            'task' => $task,
            'property' => $property,
            'model_type' => $modelTypeNamepace,
            'model_id' => $modelTypeId,
            'observer_id' => $observerId,
            'callback' => $callback,
            'user_id' => $userId
        ]);
    }

    /**
     * Check if Status is Running
     *
     * @return boolean
     */
    public function isRunning(): bool
    {
        return $this->status == ProgressStatusEnum::Running->value;
    }

    /**
     * Check if Status is Completed
     *
     * @return boolean
     */
    public function isCompleted(): bool
    {
        return $this->status == ProgressStatusEnum::Completed->value;
    }

    /**
     * Check if Status is Failed
     *
     * @return boolean
     */
    public function isFailed(): bool
    {
        return $this->status == ProgressStatusEnum::Failed->value;
    }

    /**
     * Set Progress to Complete
     *
     * @return void
     */
    public function setAsRunning(): void
    {
        $this->completed_at = null;
        $this->status = ProgressStatusEnum::Running->value;
        $this->save();
    }

    /**
     * Set Progress to Complete
     *
     * @return void
     */
    public function setAsCompleted(): void
    {
        $this->completed_at = now();
        $this->status = ProgressStatusEnum::Completed->value;
        $this->message = $this->task::getFormattedSuccessMessage($this);
        $this->save();

        $this->callback();

        if ($this->observer) {
            $this->observer->trigger();
        }
    }

    protected function callback()
    {
        if (!is_null($this->callback)) {
            $callback = unserialize($this->callback);
            $callback->getClosure()();
        }
    }

    /**
     * Set Progress to Failed
     *
     * @return void
     */
    public function setAsFailed(): void
    {
        $this->completed_at = null;
        $this->status = ProgressStatusEnum::Failed->value;
        $this->message = $this->task::getFormattedErrorMessage($this);
        $this->save();
    }

    /**
     * Set response
     *
     * @param array $response
     * @return void
     */
    public function setResponse($response): void
    {
        $this->response = $response;
        $this->save();
    }

    /**
     * Get parent observer
     *
     * @return BelongsTo
     */
    public function observer(): BelongsTo
    {
        return $this->belongsTo(Observer::class);
    }

    public function scopeUnread(Builder $builder): Builder
    {
        return $builder->whereNull('read_at');
    }

    public function markAsRead()
    {
        $this->read_at = now();
        $this->save();
    }
}
