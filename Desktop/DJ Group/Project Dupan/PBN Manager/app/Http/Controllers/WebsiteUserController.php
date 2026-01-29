<?php

namespace App\Http\Controllers;

use App\Models\Website;
use App\Models\WebsiteRole;
use App\Models\WebsiteUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Services\WordpressUserService;
use Kastanaz\Lutility\Helpers\Response;
use App\Http\Requests\Website\User\StoreWebsiteUserRequest;
use App\Http\Requests\Website\User\UpdateWebsiteUserRequest;

class WebsiteUserController extends Controller
{
    /**
     * Wordpress User Service
     *
     * @var WordpressUserService
     */
    protected WordpressUserService $service;

    /**
     * Website ID
     *
     * @var string
     */
    // protected string $websiteId;

    /**
     * Construct
     *
     * @param WordpressUserService $service
     */
    public function __construct()
    {
        $this->websiteId = Route::current()->parameter('website');
        $this->service = new WordpressUserService($this->websiteId);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Website $website)
    {
        return view('pages.website.user.index', [
            'website' => $website,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Website $website)
    {
        return view('pages.website.user.create', [
            'website' => $website,
            'roles' =>  $website->roles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWebsiteUserRequest $request, Website $website)
    {
        $data = $request->validated();

        $response = $this->service->create($data);

        if ($response->failed()) {
            return Response::back()->error();
        }

        $user = $response->json('data.user');

        $this->updateUser($website, $user, $data['plain_password']);

        return Response::route('website.user.index', $website)->success();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Website $website, WebsiteUser $user)
    {
        return view('pages.website.user.edit', [
            'website' => $website,
            'user' => $user,
            'roles' =>  $website->roles
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWebsiteUserRequest $request, Website $website, WebsiteUser $user)
    {
        $data = $request->validated();

        $response = $this->service->update($user->user_id, $data);

        if ($response->failed()) {
            return Response::back()->error();
        }

        $user = $response->json('data.user');

        $this->updateUser($website, $user, $data['plain_password']);

        return Response::route('website.user.index', $website)->success();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Website $website, WebsiteUser $user)
    {
        $response = $this->service->delete($user->user_id);

        $user->delete();

        return Response::back()->success();
    }

    public function sync(Website $website)
    {
        $response = $this->service->list();

        $userIds = [];

        foreach ($response->json('data.users') as $user) {
            $wpUser = $website->users()->where('user_id', $user['data']['ID'])->first();
            $plainPassword = $wpUser->plain_password ?? null;

            if ($user['data']['user_login'] == $website->user_log) {
                $plainPassword = $website->user_pwd;
            }

            $result = $this->updateUser($website, $user, $plainPassword);
            $userIds[] = $result->user_id;
        }

        foreach ($response->json('data.roles') as $slug => $role) {
            $this->updateRole($slug, $role);
        }

        $website->users()->whereNotIn('user_id', $userIds)->delete();

        return Response::back()->success();
    }

    protected function updateRole($slug, $role)
    {
        WebsiteRole::updateOrCreate([
            'slug' => $slug,
            'website_id' => $this->websiteId
        ], [
            'name' => $role['name'],
            'capabilities' => $role['capabilities']
        ]);
    }

    protected function updateUser($website, $user, $plainPassword = null)
    {
        $user = WebsiteUser::updateOrCreate([
            'user_id' => $user['data']['ID'],
            'website_id' => $website->id
        ], [
            'user_login' => $user['data']['user_login'],
            'user_pass' => $user['data']['user_pass'],
            'user_nicename' => $user['data']['user_nicename'],
            'user_email' => $user['data']['user_email'],
            'user_url' => $user['data']['user_url'],
            'user_registered' => $user['data']['user_registered'],
            'user_activation_key' => $user['data']['user_activation_key'],
            'user_status' => $user['data']['user_status'],
            'display_name' => $user['data']['display_name'],
            'roles' => $user['roles'],
            'plain_password' => $plainPassword
        ]);

        if ($plainPassword && $website->user_log == $user->user_login) {
            $website->update([
                'user_pwd' => $plainPassword
            ]);
        }

        return $user;
    }
}
