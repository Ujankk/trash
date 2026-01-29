<?php

namespace App\Wordpress;

use App\Models\Website;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;

class HttpClient
{
    /**
     * Website Instance
     *
     * @var Website
     */
    protected Website $website;

    /**
     * HTTP client instance
     *
     * @var PendingRequest
     */
    protected PendingRequest $http;

    /**
     * Constructor
     *
     * @param Website $website
     */
    public function __construct(Website $website)
    {
        $this->website = $website;

        $this->http = Http::baseUrl($this->website->url)->acceptJson()->withHeaders([
            'authorization' => $this->website->token
        ])->withOptions([
            'timeout' => 300,
            'verify' => false
        ]);
    }

    /**
     * Get HTTP client instance
     *
     * @return PendingRequest
     */
    public function getHttp(): PendingRequest
    {
        return $this->http;
    }
}
