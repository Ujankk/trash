<?php

namespace App\Livewire\Plugin;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Plugin;

class PluginTable extends DataTableComponent
{
    protected $model = Plugin::class;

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
            Column::make("Slug")
                ->sortable()
                ->searchable(),
            Column::make('Action', 'id')
                ->format(function ($value) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'edit',
                                'route' => route('plugin.edit', $value),
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('plugin.destroy', $value),
                            ],
                        ]
                    ]);
                }),
        ];
    }
}
