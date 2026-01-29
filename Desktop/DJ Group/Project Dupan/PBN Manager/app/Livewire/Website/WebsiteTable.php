<?php

namespace App\Livewire\Website;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Website;

class WebsiteTable extends DataTableComponent
{
    /**
     * Model namespace
     *
     * @var
     */
    protected $model = Website::class;

    /**
     * Configure table
     *
     * @return void
     */
    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setAdditionalSelects(['user_log', 'user_pwd'])
            ->setPerPageAccepted([10, 25, 50, 100, 200, 500]);
    }

    /**
     * Column Table
     *
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make("Name")
                ->sortable()
                ->searchable()
                ->format(function($value, $website) {
                    return view('components.table.name-website-login', [
                        'website' => $website
                    ]);
                }),
            Column::make("URL", "url")
                ->sortable()
                ->searchable()
                ->format(function($value) {
                    return '<a href="' . $value . '" target="_blank">' . $value . '</a>';
                })->html(),
            Column::make("HTTP Status", "http_status")
                ->sortable()
                ->searchable(),
            Column::make('Action', 'id')
                ->format(function ($value, $website) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'edit',
                                'route' => route('website.edit', $value),
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('website.destroy', $value),
                            ],
                            [
                                'type' => 'view',
                                'view' => view('components.table.manage-website-button', [
                                    'website' => $website
                                ])
                            ],
                        ]
                    ]);
                }),
        ];
    }

    /**
     * Bulk Action
     *
     * @return array
     */
    public function bulkActions(): array
    {
        return [
            'managePlugin' => 'Manage Plugin',
            'manageTheme' => 'Manage Theme',
            'managePost' => 'Manage Post',
            'manageWidget' => 'Manage Widget',
        ];
    }

    /**
     * Install Plugin
     *
     * @return void
     */
    public function managePlugin()
    {
        $this->dispatch('install-plugin', $this->getSelected());
    }

    /**
     * Install Theme
     *
     * @return void
     */
    public function manageTheme()
    {
        $this->dispatch('install-theme', $this->getSelected());
    }

    public function managePost()
    {
        $this->dispatch('manage-post', $this->getSelected());
    }

    public function manageWidget()
    {
        $this->dispatch('manage-widget', $this->getSelected());
    }
}
