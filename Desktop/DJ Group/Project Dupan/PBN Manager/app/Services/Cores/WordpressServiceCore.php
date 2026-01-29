<?php

namespace App\Services\Cores;

use App\Models\Website;
use App\Wordpress\HttpClient;

class WordpressServiceCore
{
    /**
     * Website Instance
     *
     * @var Website
     */
    protected Website $website;

    /**
     * HTTP client wordpress instance
     *
     * @var HttpClient
     */
    protected HttpClient $httpClient;

    /**
     * Constructor
     *
     * @param string $websiteId
     */
    public function __construct(string $websiteId)
    {
        $this->website = Website::find($websiteId);
        $this->httpClient = new HttpClient($this->website);
    }
}
