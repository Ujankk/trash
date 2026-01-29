<?php

namespace App\Services;

use App\Models\Website;
use App\Services\Cores\WordpressServiceCore;
use App\Wordpress\HttpClient;
use Illuminate\Http\Client\Response;

class WordpressPluginService extends WordpressServiceCore
{
    /**
     * Install Plugin
     *
     * @param array $plugins
     * @return Response
     */
    public function install(array $plugins): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/plugin/install', [
            'plugins' => $plugins
        ]);
    }

    /**
     * Activate plugim
     *
     * @param array $plugins
     * @return Response
     */
    public function activate(array $plugins): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/plugin/activate', [
            'plugins' => $plugins
        ]);
    }

    /**
     * Install & activate plugin
     *
     * @param array $plugins
     * @return Response
     */
    public function installActivate(array $plugins): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/plugin/install-activate', [
            'plugins' => $plugins
        ]);
    }

    /**
     * Deactivate plugin
     *
     * @param array $plugins
     * @return Response
     */
    public function deactivate(array $plugins): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/plugin/deactivate', [
            'plugins' => $plugins
        ]);
    }

    /**
     * Delete plugin
     *
     * @param array $plugins
     * @return Response
     */
    public function delete(array $plugins): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/plugin/delete', [
            'plugins' => $plugins
        ]);
    }

    /**
     * Deactivate % delete plugin
     *
     * @param array $plugins
     * @return Response
     */
    public function deactivateDelete(array $plugins): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/plugin/deactivate-delete', [
            'plugins' => $plugins
        ]);
    }

    /**
     * Deactivate & delete plugin
     *
     * @return Response
     */
    public function updateAll(): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/plugin/update-all');
    }

    /**
     * Check update plugin
     *
     * @return Response
     */
    public function checkUpdate(): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/plugin/check-update');
    }
}
