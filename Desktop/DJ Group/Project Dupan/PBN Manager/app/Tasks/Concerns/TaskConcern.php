<?php

namespace App\Tasks\Concerns;

use App\Models\Task;
use Illuminate\Support\Str;

trait TaskConcern
{
    /**
     * Get property
     *
     * @return array
     */
    public function getProperty(): array
    {
        return $this->property;
    }

    /**
     * Set Property
     *
     * @param array $property
     * @return void
     */
    public function setProperty(array $property): void
    {
        $this->property = $property;
    }

    /**
     * Create task
     *
     * @param string $modelTypeNamepace
     * @param string $modelTypeId
     * @param string|null $observerId
     * @return Task
     */
    public function createTask(string $modelTypeNamepace, string $modelTypeId, $observerId = null, $callback = null, $userId = null): Task
    {
        return Task::generate($this->getTaskName(), $this::class, $this->getProperty(), $modelTypeNamepace, $modelTypeId, $observerId, $callback, $userId);
    }

    /**
     * Get task name
     *
     * @return string
     */
    protected function getTaskName(): string
    {
        if (property_exists($this, 'taskName') && $this->taskName) {
            return $this->taskName;
        }
        return str_replace(" Task", '', Str::headline(basename(str_replace('\\', '/', get_class($this)))));
    }
}
