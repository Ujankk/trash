<?php

namespace App\Livewire\Theme;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Theme;

class ThemeTable extends DataTableComponent
{
    protected $model = Theme::class;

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
                                'route' => route('theme.edit', $value),
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('theme.destroy', $value),
                            ],
                        ]
                    ]);
                }),
        ];
    }
}
