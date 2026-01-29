<div>
    <div class="form-group">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr wire:key="chk-post-{{ $post->id }}">
                        <td>
                            <div class="form-check">
                                <input type="checkbox" value="{{ $post->id }}" wire:model.live="postPushList" class="form-check-input">
                            </div>
                        </td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->created_at->format('d F Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div>{{ $posts->links() }}</div>
    </div>
    <div class="form-group mt-3">
        <label for="post_status">Status</label>
        <x-select name="post_status[]" id="post_status" :options="$postStatus->pluck('name', 'slug')" />
    </div>

    <div class="form-group mt-3">
        <div class="form-check">
            <input name="delete_after_push" class="form-check-input" type="checkbox" id="delete_after_push" value="1" >
            <x-input-label for="delete_after_push" label="Delete Post From List" class="form-check-label" />
        </div>
    </div>

    <div class="form-group mt-5">
        <span>Selected Post: <strong>{{ count($postPushList) }}</strong></span>
    </div>

    <input type="hidden" name="posts-list-input" value="{{ json_encode($postPushList) }}">
</div>
