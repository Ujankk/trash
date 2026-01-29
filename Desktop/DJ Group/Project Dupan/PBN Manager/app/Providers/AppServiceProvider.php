<?php

namespace App\Providers;

use App\Models\Task;
use Illuminate\Support\Str;
use Dedoc\Scramble\Scramble;
use Illuminate\Routing\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ini_set("memory_limit",'-1');
        ini_set('max_execution_time', 0);
        ini_set('auto_detect_line_endings', true);

        // Task::resolveRelationUsing('type', function (Task $taskModel) {
        //     return $taskModel->belongsTo($taskModel->model_type, 'model_id');
        // });

        Scramble::configure()
            ->routes(function (Route $route) {
                return Str::startsWith($route->uri, 'api/');
            });
        
        if (config('app.force_https')) {
            URL::forceScheme('https');
        }
    }
}
