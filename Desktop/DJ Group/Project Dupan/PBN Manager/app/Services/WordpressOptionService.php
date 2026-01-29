<?php

namespace App\Services;

use App\Models\Website;
use App\Wordpress\HttpClient;
use Illuminate\Http\Client\Response;

class WordpressOptionService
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

    /**
     * Get options
     *
     * @return Response
     */
    public function list(): Response
    {
        return $this->httpClient->getHttp()->get('wp-json/pbn/v1/option');
    }

    /**
     * Update options
     *
     * @return Response
     */
    public function update($options): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/option', $options);
    }
}
