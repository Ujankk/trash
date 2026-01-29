<?php

namespace App\Actions;

use App\Models\Task;
use App\Models\Widget;
use App\Services\WordpressWidgetService;

class PushWidgetAction extends Action implements ActionContract
{
    /**
     * Task model instance
     *
     * @var Task
     */
    protected Task $task;

    /**
     * Construct
     *
     * @param Task $task
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function action(): void
    {
        $service = new WordpressWidgetService($this->task->type->id);

        $response = $service->update([
            'widgets' => $this->format($this->task->property['widget']),
        ]);
        $this->task->setResponse($response->json());
    }

    private function format($widgetId)
    {
        $widget = Widget::find($widgetId);

        $format = $widget->format;

        return $format;
    }
}
