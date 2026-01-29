<div class="row">
    <div class="col-md-4">
        <div><h3>Official Theme</h3></div>
        <div class="table-responsive">

            <div class="mb-2 d-flex">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" wire:model="search">
                <button type="button" class="btn btn-outline-success" wire:click="searchTheme()" type="submit">Search</button>
            </div>

            <table class="table m-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($themes as $theme)
                        <tr>
                            <td>{{ $theme['name'] }}</td>
                            <td>{!! isset($theme['template']) ? '<span class="badge text-bg-info">CHILD</span>' : '' !!}</td>
                            <td>
                                @if (!$this->isInList($theme['slug']))
                                    <button type="button" wire:click="addTheme('{{ $theme['slug'] }}')" class="btn btn-sm btn-success"><i class="bi bi-plus-square"></i></button>
                                @else
                                    <button type="button" wire:click="removeTheme('{{ $theme['slug'] }}')" class="btn btn-sm btn-danger"><i class="bi bi-x-square"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-2">
                {{ $themes->links() }}
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div><h3>Custom Theme</h3></div>
        <div class="table-responsive">
            <table class="table m-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customThemes as $theme)
                        <tr>
                            <td>{{ $theme->name }}</td>
                            <td>
                                @if (!$this->isInList($theme['slug']))
                                    <button type="button" wire:click="addTheme('{{ $theme->slug }}', true)" class="btn btn-sm btn-success"><i class="bi bi-plus-square"></i></button>
                                @else
                                    <button type="button" wire:click="removeTheme('{{ $theme->slug }}')" class="btn btn-sm btn-danger"><i class="bi bi-x-square"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div><h3>Installing Theme</h3></div>
        <div class="table-responsive">
            <table class="table m-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($themeInstallList as $theme)
                        <tr>
                            <td>{{ $theme['name'] }}</td>
                            <td>{{ $theme['custom'] ? 'Custom' : 'Official' }}</td>
                            <td>
                                @if ($activeTheme == $theme['slug'])
                                    <span class="badge text-bg-success">ACTIVE</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" wire:click="removeTheme('{{ $theme['slug'] }}')" class="btn btn-sm btn-danger"><i class="bi bi-x-square"></i></button>
                                @if ($activeTheme != $theme['slug'])
                                    <button type="button" wire:click="setActive('{{ $theme['slug'] }}', true)" class="btn btn-sm btn-success">Active</button>
                                @else
                                    <button type="button" wire:click="removeThemeActive('{{ $theme['slug'] }}')" class="btn btn-sm btn-danger">Cancel</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="install-theme-active-slug" value="{{ $activeTheme }}">
    <input type="hidden" name="install-themes-list-input" value="{{ json_encode($themeInstallList) }}">
</div>
