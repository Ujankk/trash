<?php

namespace App\Livewire\Widget;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Widget;

class WidgetTable extends DataTableComponent
{
    protected $model = Widget::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function columns(): array
    {
        return [
            Column::make("Name")
                ->sortable()
                ->searchable(),
            Column::make('Action', 'id')
                ->format(function ($value) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'edit',
                                'route' => route('widget.edit', $value),
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('widget.destroy', $value),
                            ],
                        ]
                    ]);
                }),
        ];
    }
}
