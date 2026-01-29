@php
    foreach ($actions as $key => $action) {
        if (!isset($actions[$key]['toggle'])) {
            $actions[$key]['toggle'] = true;
        }
    }
@endphp

<div class="fm">

    @foreach ($actions as $action)

        @if ($action['type'] == 'edit' && $action['toggle'])
            <a href="{{ $action['route'] }}" class="btn btn-sm btn-warning pr-1">
                <span class="d">Edit</span>
                @if (isset($action['icon']))
                    {!! $action['icon'] !!}
                @else
                    <i class="fas fa-pencil"></i>
                @endif
            </a>
        @endif
        @if ($action['type'] == 'detail' && $action['toggle'])
            <a href="{{ $action['route'] }}" class="btn btn-sm btn-info pr-1 text-white">
                <span class="d">{{ $action['label'] ?? 'Detail' }}</span>
                @if (isset($action['icon']))
                    {!! $action['icon'] !!}
                @else
                    <i class="bi bi-search"></i>
                @endif
            </a>
        @endif
        @if ($action['type'] == 'delete' && $action['toggle'])
            <form action="{{ $action['route'] }}" method="post" class="d-inline-block pr-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger d-inline-block" onclick="return confirm('Are you sure?');">
                    <span class="d">{{ $action['label'] ?? 'Delete' }}</span>
                    @if (isset($action['icon']))
                        {!! $action['icon'] !!}
                    @else
                        <i class="fas fa-trash"></i>
                    @endif
                </button>
            </form>
        @endif
        @if ($action['type'] == 'restore' && $action['toggle'])
            <form action="{{ $action['route'] }}" method="post" class="d-inline-block pr-1">
                @csrf
                <button type="submit" class="btn btn-sm d-inline-block" onclick="return confirm('Are you sure?');">
                    <span class="d">Restore</span>
                    <i class="fas fa-sync"></i>
                </button>
            </form>
        @endif
        @if ($action['type'] == 'custom' && $action['toggle'])
            <a href="{{ $action['route'] }}" class="btn btn-sm d-inline-block">
                <span class="d">{{ $action['label'] }}</span>
                {!! $action['icon'] !!}
            </a>
        @endif
        @if ($action['type'] == 'dropdown')
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ $action['label'] }}
                </button>
                <ul class="dropdown-menu" style="">

                    @foreach ($action['actions'] as $item)
                        <li><a class="dropdown-item" href="{{ $item['route'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if ($action['type'] == 'view' && $action['toggle'])
            {!! $action['view'] !!}
        @endif
    @endforeach
</div>
