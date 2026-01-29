<?php

namespace App\Console\Commands;

use App\Models\Website;
use App\Models\Scheduler;
use App\Services\PostService;
use Illuminate\Console\Command;
use App\Tasks\SchedulePushPostTask;
use App\Tasks\Observers\DeleteSinglePostAfterPushObserver;

class CheckSchedulerCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-scheduler';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if there scheduler need to run';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $service = new PostService;

        foreach (Scheduler::available()->orderBy('schedule_at', 'asc')->limit(2)->get() as $scheduler) {
            $scheduler->setAsRunning();

            $service->setWebsite($scheduler->website_id)->schedulerPush($scheduler);
        }
    }
}
