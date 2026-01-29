<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class WordpressApiService
{
    /**
     * Wordpress Base URL
     *
     * @var string
     */
    protected string $baseUrl = 'https://api.wordpress.org';

    /**
     * Per Page Request
     *
     * @var integer
     */
    protected ?int $perPage = 10;

    /**
     * Search Request
     *
     * @var string|null
     */
    protected ?string $search = null;

    /**
     * Page Request
     *
     * @var integer|null
     */
    protected ?int $page = null;

    /**
     * Timeout http request
     *
     * @var integer
     */
    protected int $timeout = 500;

    /**
     * Http Client
     *
     * @return \Illuminate\Http\Client\PendingRequest
     */
    protected function http(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::baseUrl($this->baseUrl)->withOptions(['timeout' => $this->timeout]);
    }

    /**
     * Request Array Format
     *
     * @return array
     */
    protected function request(): array
    {
        $request = [];

        if ($this->perPage) {
            $request['per_page'] = $this->perPage;
        }

        if ($this->page) {
            $request['page'] = $this->page;
        }

        if ($this->search) {
            $request['search'] = $this->search;
        }

        return $request;
    }

    /**
     * Set Per Page
     *
     * @param integer $perPage
     * @return self
     */
    public function setPerPage(int $perPage): self
    {
        $this->perPage = $perPage;

        return $this;
    }

    /**
     * Set Page
     *
     * @param integer $page
     * @return self
     */
    public function setPage(int $page): self
    {
        $this->page = $page;

        return $this;
    }

    /**
     * Set Search
     *
     * @param string $search
     * @return self
     */
    public function setSearch(string $search): self
    {
        $this->search = $search;

        return $this;
    }

    /**
     * Get Per Page
     *
     * @return integer
     */
    public function getPerPage(): int
    {
        return $this->perPage;
    }

    /**
     * Get Page
     *
     * @return integer
     */
    public function getPage(): int
    {
        return $this->page;
    }

    protected function paginate(array $data, int $total, int $page): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return new LengthAwarePaginator($data, $total, $this->getPerPage(), $page);
    }

    /**
     * Get Plugins
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPlugins(): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $response = $this->http()->get('plugins/info/1.2', [
            'action' => 'query_plugins',
            'request' => $this->request()
        ]);

        $data = $response->json();

        return $this->paginate($data['plugins'], $data['info']['results'], $data['info']['page']);
    }

    /**
     * Get Plugin
     *
     * @param string $slug
     * @return array
     */
    public function getPlugin(string $slug): array
    {
        $response = $this->http()->get('plugins/info/1.2', [
            'action' => 'plugin_information',
            'request' => ['slug' => $slug]
        ]);

        return $response->json();
    }

    /**
     * Get theme information by slug
     *
     * @return mixed
     */
    public function getTheme(string $slug)
    {
        $response = $this->http()->get('themes/info/1.2', [
            'action' => 'theme_information',
            'request' => [
                'slug' => $slug
            ]
        ]);

        return $response->json();
    }

    /**
     * Get Themes
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getThemes(): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $response = $this->http()->get('themes/info/1.2', [
            'action' => 'query_themes',
            'request' => $this->request(),
        ]);

        $data = $response->json();

        return $this->paginate($data['themes'], $data['info']['results'], $data['info']['page']);
    }
}
