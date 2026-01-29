<?php

namespace App\Services;

use App\Models\Website;
use App\Wordpress\HttpClient;
use Illuminate\Http\Client\Response;

class WordpressThemeService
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
     * Install Theme
     *
     * @param array $themes
     * @return void
     */
    public function install(array $themes): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/theme/install', [
            'themes' => $themes
        ]);
    }

    /**
     * Activate theme
     *
     * @param array $theme
     * @return void
     */
    public function activate(array $theme): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/theme/activate', [
            'theme' => $theme
        ]);
    }

    /**
     * Install & activate theme
     *
     * @param array $themes
     * @param string $activeThemeSlug
     * @return void
     */
    public function installActivate(array $themes, string $activeThemeSlug): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/theme/install-activate', [
            'themes' => $themes,
            'active' => $activeThemeSlug
        ]);
    }

    /**
     * Delete Theme
     *
     * @param array $themes
     * @return void
     */
    public function delete(array $themes): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/theme/delete', [
            'themes' => $themes
        ]);
    }

    /**
     * Update All Theme
     *
     * @return void
     */
    public function updateAll(): Response
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/theme/update-all');
    }
}
