<?php

namespace App\Services;

use App\Services\Cores\WordpressServiceCore;
use Illuminate\Http\Client\Response;

class WordpressWidgetService extends WordpressServiceCore
{
    /**
     * Get widgets
     *
     * @return Response
     */
    public function get(): Response
    {
        return $this->httpClient->getHttp()->get('wp-json/pbn/v1/widget');
    }

    /**
     * Update widgets
     *
     * @return Response
     */
    public function update($widgets): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/widget', $widgets);
    }
}
