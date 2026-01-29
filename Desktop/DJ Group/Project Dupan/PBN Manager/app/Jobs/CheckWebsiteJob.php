<?php

namespace App\Jobs;

use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use App\Services\WordpressOptionService;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class CheckWebsiteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $except = null;

    /**
     * Create a new job instance.
     */
    public function __construct($except = null)
    {
        $this->except = $except;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach (Website::when($this->except,  fn ($query) => $query->where('http_status', '!=', $this->except))->cursor() as $website) {
            try {
                $service = new WordpressOptionService($website->id);
                $response = $service->list();

                $code = $response->status();
            } catch (\Illuminate\Http\Client\ConnectionException $th) {
                $code = 408;
            }
            $website->update([
                'http_status' => $code
            ]);
        }
    }
}
