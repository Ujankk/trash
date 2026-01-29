<div class="row">
    <div class="col-md-4">
        <div><h3>Official Plugin</h3></div>
        <div class="table-responsive">

            <div class="mb-2 d-flex">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" wire:model="search">
                <button type="button" class="btn btn-outline-success" wire:click="searchPlugin()" type="submit">Search</button>
            </div>

            <table class="table m-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($plugins as $plugin)
                        <tr>
                            <td>{{ $plugin['name'] }}</td>
                            <td>
                                @if (!$this->isInList($plugin['slug']))
                                    <button type="button" wire:click="add('{{ $plugin['slug'] }}')" class="btn btn-sm btn-success"><i class="bi bi-plus-square"></i></button>
                                @else
                                    <button type="button" wire:click="remove('{{ $plugin['slug'] }}')" class="btn btn-sm btn-danger"><i class="bi bi-x-square"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-2">
                {{ $plugins->links() }}
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div><h3>Custom Plugin</h3></div>
        <div class="table-responsive">
            <table class="table m-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customPlugins as $plugin)
                        <tr>
                            <td>{{ $plugin->name }}</td>
                            <td>
                                @if (!$this->isInList($plugin['slug']))
                                    <button type="button" wire:click="add('{{ $plugin->slug }}', true)" class="btn btn-sm btn-success"><i class="bi bi-plus-square"></i></button>
                                @else
                                    <button type="button" wire:click="remove('{{ $plugin->slug }}')" class="btn btn-sm btn-danger"><i class="bi bi-x-square"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div><h3>Installing Plugin</h3></div>
        <div class="table-responsive">
            <table class="table m-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($installList as $plugin)
                        <tr>
                            <td>{{ $plugin['name'] }}</td>
                            <td>{{ $plugin['custom'] ? 'Custom' : 'Official' }}</td>
                            <td>
                                <button type="button" wire:click="remove('{{ $plugin['slug'] }}')" class="btn btn-sm btn-danger"><i class="bi bi-x-square"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <input type="hidden" name="install-list-input" value="{{ json_encode($installList) }}">
</div>
