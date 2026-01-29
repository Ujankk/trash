<?php

namespace App\Actions;

use App\Models\Task;
use App\Models\Widget;
use App\Services\WordpressWidgetService;

class ImportWidgetAction extends Action implements ActionContract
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
        $response = $service->get();
        $this->task->setResponse($response->json());
        $this->import($response->json('data'));
    }

    public function import($data)
    {
        $data = array_values($data);
        $sidebar = $data[0];

        $format = [];
        $inc = 0;

        foreach ($sidebar as $key => $widget) {
            $format[$inc] = [
                'name' => $widget['option']
            ];
            if (isset($widget['title'])) {
                $format[$inc]['title'] = $widget['title'];
            }
            if (isset($widget['text'])) {
                $format[$inc]['text'] = $widget['text'];
            }
            if (isset($widget['filter'])) {
                $format[$inc]['filter'] = $widget['filter'];
            }
            if (isset($widget['number'])) {
                $format[$inc]['number'] = $widget['number'];
            }
            if (isset($widget['device_display'])) {
                $format[$inc]['device_display'] = $widget['device_display'];
            }
            if (isset($widget['content'])) {
                $format[$inc]['content'] = $widget['content'];
            }
            $inc++;
        }
        Widget::updateOrCreate([
            'name' => $this->task->type->name
        ], [
            'format' => $format
        ]);
    }
}
