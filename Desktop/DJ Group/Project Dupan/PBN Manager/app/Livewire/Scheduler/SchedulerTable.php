<?php

namespace App\Livewire\Scheduler;

use App\Models\Scheduler;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;

class SchedulerTable extends DataTableComponent
{
    public function builder(): Builder
    {
        return Scheduler::query()
            ->idle()
            ->select([
                'schedulers.id',
                'schedulers.name',
                'schedulers.post_id',
                'schedulers.delete_after',
                'schedulers.post_status',
                'schedulers.schedule_at',
                'schedulers.quota',
                'schedulers.website_ids',
                'schedulers.status',
                'schedulers.completed_at',
                'schedulers.created_at',
                'schedulers.updated_at'
            ]);
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id')->setAdditionalSelects(['schedulers.status', 'schedulers.website_ids']);
    }

    public function columns(): array
    {
        return [
            Column::make('Name')
                ->sortable()
                ->searchable(),
            Column::make('Websites', 'website_ids')
                ->format(function ($value, $scheduler) {
                    // Akses website_ids langsung dari model
                    $websiteIds = $scheduler->website_ids;
                    
                    if (!$websiteIds || (is_array($websiteIds) && empty($websiteIds))) {
                        return '<span class="text-muted">-</span>';
                    }
                    
                    // Pastikan website_ids adalah array
                    $ids = is_array($websiteIds) ? $websiteIds : [$websiteIds];
                    $ids = array_filter($ids, function($id) {
                        return !empty($id);
                    });
                    
                    if (empty($ids)) {
                        return '<span class="text-muted">-</span>';
                    }
                    
                    $websites = \App\Models\Website::whereIn('id', $ids)->get();
                    if ($websites->isEmpty()) {
                        return '<span class="text-muted">-</span>';
                    }
                    
                    return $websites->pluck('name')->join(', ');
                })->html(),
            Column::make('Post', 'post.title')
                ->sortable()
                ->searchable(),
            Column::make('Quota', 'quota')
                ->sortable()
                ->searchable(),
            Column::make('Action', 'id')
                ->format(function ($value, $scheduler) {
                    return view('components.table.action', [
                        'actions' => [
                            [
                                'type' => 'edit',
                                'route' => route('scheduler.edit', $value),
                                'toggle' => $scheduler->isIdle(),
                            ],
                            [
                                'type' => 'delete',
                                'route' => route('scheduler.destroy', $value),
                                'toggle' => $scheduler->isIdle(),
                            ],
                        ]
                    ]);
                }),
        ];
    }
}
