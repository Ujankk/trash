<?php

namespace App\Console\Commands;

use App\Models\TempPlugin;
use App\Services\WordpressApiService;
use Illuminate\Console\Command;

class DebugCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'debug';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $service = new WordpressApiService;
        $plugins = $service->setPerPage(25)->getPlugins();

        TempPlugin::setData($plugins->all());
    }
}
