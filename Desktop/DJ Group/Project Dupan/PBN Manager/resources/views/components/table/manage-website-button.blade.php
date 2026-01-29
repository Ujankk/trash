<div class="btn-group">
    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        Manage
    </button>
    <ul class="dropdown-menu" style="">
        <li><a class="dropdown-item" href="{{ route('website.user.index', $website->id) }}">Users</a></li>
        <li><a class="dropdown-item" href="{{ route('website.post.index', $website->id) }}">Posts</a></li>
        <li><a class="dropdown-item" href="{{ route('website.option.index', $website->id) }}">Option</a></li>
        <li>
            <x-table.website-login-button :url="$website->getLoginUrl()" :login="$website->user_log" :password="$website->user_pwd" link />
        </li>
        {{-- <li><a class="dropdown-item" href="#">Another action</a></li>
        <li><a class="dropdown-item" href="#">Something else here</a></li>
        <li>
            <hr class="dropdown-divider">
        </li>
        <li><a class="dropdown-item" href="#">Separated link</a></li> --}}
    </ul>
</div>
