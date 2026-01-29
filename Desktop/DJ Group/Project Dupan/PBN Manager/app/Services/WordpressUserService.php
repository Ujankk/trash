<?php

namespace App\Services;

use App\Models\Website;
use App\Wordpress\HttpClient;
use Illuminate\Http\Client\Response;

class WordpressUserService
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
     * Get user
     *
     * @return Response
     */
    public function list(): Response
    {
        return $this->httpClient->getHttp()->get('wp-json/pbn/v1/user');
    }

    public function create(array $data)
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/user', [
            'username' => $data['user_login'],
            'email' => $data['user_email'],
            'password' => $data['plain_password'],
            'user_url' => $data['user_url'],
            'role' => $data['role']
        ]);
    }

    public function update($id, $data)
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/user/update', [
            'user_id' => $id,
            'user_email' => $data['user_email'],
            'user_pass' => $data['plain_password'],
            'user_url' => $data['user_url'],
            'role' => $data['role']
        ]);
    }

    public function delete($id)
    {
        return $this->httpClient->getHttp()->post('wp-json/pbn/v1/user/delete', [
            'user_id' => $id,
        ]);
    }
}
