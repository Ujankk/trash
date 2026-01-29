<?php

namespace App\Livewire\Website\Post;

use App\Models\WebsitePost;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;

class WebsitePostTable extends DataTableComponent
{
    public $website;

    /**
     * The base query.
     */
    public function builder(): Builder
    {
        return WebsitePost::where('website_id', $this->website->id);
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id')->setAdditionalSelects([]);
    }

    public function columns(): array
    {
        return [
            Column::make('Title', 'post_title')
                ->sortable()
                ->searchable(),
            Column::make('Status', 'post_status')
                ->sortable()
                ->searchable(),
            Column::make('Post Date', 'post_date')
                ->sortable()
                ->searchable(),
            Column::make('Action', 'id')
                ->format(function ($value, $post) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'edit',
                                'route' => route('website.post.edit', [$this->website, $value]),
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('website.post.destroy', [$this->website, $value]),
                                'label' => 'Trash',
                                'toggle' => $post->post_status !== 'trash'
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('website.post.destroy', [$this->website, $value, 'force=1']),
                            ],
                        ]
                    ]);
                }),
        ];
    }
}
