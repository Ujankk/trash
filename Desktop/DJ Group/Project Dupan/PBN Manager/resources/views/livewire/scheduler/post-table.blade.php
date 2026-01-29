<div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>
                        #
                        {{-- <div class="form-check">
                            <input type="checkbox" value="1" wire:change="checkAll" class="form-check-input">
                        </div> --}}
                    </th>
                    <th>Title</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>
                            <div class="form-check">
                                <input type="checkbox" value="{{ $post->id }}" wire:model.live="selected" class="form-check-input">
                            </div>
                        </td>
                        <td>{{ $post->title }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div>
            {{ $posts->links() }}
        </div>
    </div>

    @foreach($selected as $post)
        <input type="hidden" name="posts[]" value="{{ $post }}">
    @endforeach
</div>
