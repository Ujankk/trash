<?php

namespace App\Services;

use App\Models\Website;
use App\Wordpress\HttpClient;
use Illuminate\Http\Client\Response;
use App\Services\Cores\WordpressServiceCore;

class WordpressTaxonomyService extends WordpressServiceCore
{
    /**
     * Get Taxonomy
     *
     * @return \Illuminate\Http\Client\Response
     */
    public function get(): Response
    {
        return $this->httpClient->getHttp()->get('wp-json/pbn/v1/taxonomy');
    }
}
