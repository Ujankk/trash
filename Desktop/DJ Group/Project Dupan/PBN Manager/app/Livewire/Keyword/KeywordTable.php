<?php

namespace App\Livewire\Keyword;

use App\Models\Keyword;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;

class KeywordTable extends DataTableComponent
{
    public function builder(): Builder
    {
        return Keyword::query();
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function columns(): array
    {
        return [
            Column::make('Name')
                ->sortable()
                ->searchable(),
            Column::make('Action', 'id')
                ->format(function ($value, $keywords) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'edit',
                                'route' => route('keywords.edit', $value),
                                'toggle' => true,
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('keywords.destroy', $value),
                                'toggle' => true,
                            ],
                        ]
                    ]);
                }),
        ];
    }
}
