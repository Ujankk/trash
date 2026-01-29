@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            @include('partials.breadcrumb', [
                'title' => 'Keywords',
            ])
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Keywords</h5>
                    <a href="{{ route('keywords.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Create Keyword
                    </a>
                </div>
                <div class="card-body">
                            @livewire('keyword.keyword-table')
                        </div>
            </div>
        </div>
    </div>
@endsection