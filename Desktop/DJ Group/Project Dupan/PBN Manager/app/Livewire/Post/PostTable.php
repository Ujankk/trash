<?php

namespace App\Livewire\Post;

use App\Models\Post;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\ImageColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectFilter;

class PostTable extends DataTableComponent
{
    /**
     * Model namespace
     *
     * @var
     */
    protected $model = Post::class;

    /**
     * Configure table
     *
     * @return void
     */
    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setAdditionalSelects(['featured_image_url', 'featured_image_file', 'source', 'status', 'keyword_id']);
    }

    /**
     * Configure the query builder.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function builder(): \Illuminate\Database\Eloquent\Builder
    {
        return Post::query()->with('keyword');
    }

    /**
     * Column Table
     *
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make("Title")
                ->sortable()
                ->searchable(),
            Column::make('Keyword', 'keyword_id')
                ->format(function ($value, $model) {
                    if ($model->keyword) {
                        return '<span class="badge text-bg-info">' . e($model->keyword->name) . '</span>';
                    }
                    return '<span class="text-muted">-</span>';
                })->html(),
            Column::make('Image', 'id')
                ->format(function ($value, $model) {
                    return view('components.table.image-view', [
                        'src' => $model->getFeaturedImage(),
                        'caption' => $model->title
                    ]);
                }),
            Column::make('Source', 'source')
                ->sortable()
                ->searchable()
                ->format(function ($value) {
                    if (!$value) {
                        return '<span class="badge text-bg-secondary">-</span>';
                    }
                    $badgeClass = $value === 'AI' ? 'text-bg-info' : 'text-bg-primary';
                    return '<span class="badge ' . $badgeClass . '">' . $value . '</span>';
                })->html(),
            Column::make('Status', 'status')
                ->sortable()
                ->searchable()
                ->format(function ($value) {
                    $status = $value ?? 'review';
                    $badgeClasses = [
                        'review' => 'text-bg-warning',
                        'ready' => 'text-bg-success',
                    ];
                    $badgeClass = $badgeClasses[$status] ?? 'text-bg-secondary';
                    $statusLabel = ucfirst($status);
                    return '<span class="badge ' . $badgeClass . '">' . $statusLabel . '</span>';
                })->html(),
            Column::make('Action', 'id')
                ->format(function ($value) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'edit',
                                'route' => route('post.edit', $value),
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('post.destroy', $value),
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
            'push' => 'Push',
        ];
    }

    /**
     * Push posts
     *
     * @return void
     */
    public function push()
    {
        $this->dispatch('push-website', $this->getSelected());
    }
}
