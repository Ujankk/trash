<?php

namespace App\Livewire\Task;

use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;

class TaskTable extends DataTableComponent
{
    public $user;

    /**
     * The base query.
     */
    public function builder(): Builder
    {
        return Task::selectRaw('tasks.*, IF(user_tasks.id IS NULL, 1, 0) AS is_new')
            ->leftJoin('user_tasks', 'user_tasks.task_id', 'tasks.id');
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id')->setDefaultSort('tasks.created_at', 'desc');
    }

    public function columns(): array
    {
        return [
            Column::make('Name')
                ->sortable()
                ->searchable(),
            Column::make('Message')
                ->sortable()
                ->searchable(),
            Column::make('Status')
                // ->sortable()
                // ->searchable()
                ->format(function($value, $task) {
                    return $task->is_new ? '<span class="badge text-bg-danger">New</span>' : '';
                })->html(),
            Column::make('Created At')
                ->sortable()
                ->searchable()
                ->format(function($value) {
                    return $value->diffForHumans();
                }),
            Column::make('Action', 'id')
                ->format(function ($value) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'detail',
                                'label' => 'View',
                                'route' => route('task.show', $value),
                                'icon' => ''
                            ],
                        ]
                    ]);
                }),
        ];
    }
}
