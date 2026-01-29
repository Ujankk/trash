@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Task',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" title="Collapse">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">

                            <table class="table">
                                <tr>
                                    <th scope="row">Name</th>
                                    <td>{{ $task->name }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Message</th>
                                    <td>{{ $task->message }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Created At</th>
                                    <td>{{ $task->created_at->diffForHumans() }} - {{ $task->created_at }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Progress</th>
                                    <td>
                                        @if ($task->isRunning())
                                            <span class="badge text-bg-secondary">
                                                PROCESSING
                                                <div class="spinner-border text-white" role="status" style="height: 1em; width: 1em;">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                            </span>
                                        @elseif ($task->isCompleted())
                                            <span class="badge text-bg-success">SUCCESS</span>
                                        @else
                                            <span class="badge text-bg-danger">FAILED</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
