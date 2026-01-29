<div>
    <a class="nav-link" data-bs-toggle="dropdown" href="#">
        <i class="bi bi-bell-fill"></i>
        @if ($unread > 0)
            <span class="navbar-badge badge text-bg-danger">{{ $unread }}</span>
        @endif
    </a>
    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end task">
        @foreach ($tasks as $task)
            <a href="{{ route('task.show', $task) }}" class="dropdown-item {{ $task->is_new ? 'new' : '' }}" wire:key="{{ $task->id }}">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                    </div>
                    <div class="flex-grow-1">
                        <h3 class="dropdown-item-title">
                            {{ $task->name }}
                            <span class="float-end fs-7">
                                @if ($task->isRunning())
                                    <div class="spinner-border text-primary" role="status" style="height: 1.5em; width: 1.5em;">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                @else
                                    @if ($task->isCompleted())
                                        <i class="bi bi-check-lg text-success" style="font-size: 1.5em;"></i>
                                    @else
                                        <i class="bi bi-x-lg text-danger" style="font-size: 1.5em;"></i>
                                    @endif
                                @endif
                            </span>
                        </h3>
                        <p class="fs-7">
                            @if ($task->message)
                                @if (str_contains($task->message, 'FAILED'))
                                    {!! str_replace('FAILED:', '<span class="text-danger fw-bold">FAILED</span>', $task->message) !!}
                                @elseif (str_contains($task->message, 'SUCCESS'))
                                    {!! str_replace('SUCCESS:', '<span class="text-success fw-bold">SUCCESS</span>', $task->message) !!}
                                @endif
                            @else
                                Loading...
                            @endif
                        </p>
                        <p class="fs-7 text-secondary"><i class="bi bi-clock-fill me-1"></i> {{ $task->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </a>
            <div class="dropdown-divider"></div>
        @endforeach
        <a href="{{ route('task.index') }}" class="dropdown-item dropdown-footer">See All Tasks</a>
    </div>
</div>
