<?php

namespace App\Tasks;

use App\Models\Task as TaskModel;
use App\Tasks\Concerns\TaskConcern;
use Laravel\SerializableClosure\SerializableClosure;

class Task
{
    use TaskConcern;

    /**
     * Task name
     *
     * @var string
     */
    protected string $taskName = '';

    /**
     * Property
     *
     * @var array
     */
    protected array $property = [];

    /**
     * Task model instance
     *
     * @var TaskModel
     */
    protected TaskModel $task;

    /**
     * Construct
     *
     * @param array $property
     */
    public function __construct(array $property = [], string $modelTypeNamepace, string $modelTypeId, $observerId = null, $callback = null)
    {
        $this->setProperty($property);

        if (!is_null($callback)) {
            SerializableClosure::setSecretKey(config('app.key'));
            $callback = serialize(new SerializableClosure($callback));
        }

        $this->task = $this->createTask($modelTypeNamepace, $modelTypeId, $observerId, $callback, auth()->user()->id);
    }

    /**
     * Get Success Message
     *
     * @param TaskModel $task
     * @return string
     */
    public static function getSuccessMessage(TaskModel $task): string
    {
        return $task->name;
    }

    /**
     * Get Error Message
     *
     * @param TaskModel $task
     * @return string
     */
    public static function getErrorMessage(TaskModel $task): string
    {
        return $task->name;
    }

    /**
     * Get Formatted Success Message
     *
     * @param TaskModel $task
     * @return string
     */
    public static function getFormattedSuccessMessage(TaskModel $task): string
    {
        return 'SUCCESS: ' . static::getSuccessMessage($task);
    }

    /**
     * Get Formatted Error Message
     *
     * @param TaskModel $task
     * @return string
     */
    public static function getFormattedErrorMessage(TaskModel $task): string
    {
        return 'FAILED: ' . static::getErrorMessage($task);
    }
}
