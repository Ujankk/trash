<?php

namespace App\Livewire\Website\User;

use App\Models\WebsiteUser;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;

class WebsiteUserTable extends DataTableComponent
{
    public $website;

    /**
     * The base query.
     */
    public function builder(): Builder
    {
        return WebsiteUser::where('website_id', $this->website->id);
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id')->setAdditionalSelects(['plain_password']);
    }

    public function columns(): array
    {
        return [
            Column::make('User Login', 'user_login')
                ->sortable()
                ->searchable(),
            Column::make('Email', 'user_email')
                ->sortable()
                ->searchable(),
            Column::make('Role', 'roles')
                ->format(function($value) {
                    return $value[0];
                }),
            Column::make('Status', 'user_login')
                ->format(function($value) {
                    return $value == $this->website->user_log ? '<span class="badge text-bg-primary">Default</span>' : '';
                })->html(),
            Column::make('Action', 'id')
                ->format(function ($value, $user) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'edit',
                                'route' => route('website.user.edit', [$this->website, $value]),
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('website.user.destroy', [$this->website, $value]),
                            ],
                            [
                                'type' => 'view',
                                'view' => view('components.table.website-login-button', [
                                    'url' => $this->website->getLoginUrl(),
                                    'login' => $user->user_login,
                                    'password' => $user->plain_password,
                                ])
                            ],
                        ]
                    ]);
                }),
        ];
    }
}
