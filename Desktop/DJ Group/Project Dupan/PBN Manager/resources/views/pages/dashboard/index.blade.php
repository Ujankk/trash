@extends('layouts.app')

@section('content')
    <div class="app-content-header"><!--begin::Container-->
        <div class="container-fluid"><!--begin::Row-->
            @include('partials.breadcrumb', [
                'title' => 'Dashboard',
            ])
        </div><!--end::Container-->
    </div>
    <div class="app-content"><!--begin::Container-->
        <div class="container-fluid"><!--begin::Row-->
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <x-widgets.plugin-info-widget />
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <x-widgets.website-widget />
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <x-widgets.post-widget />
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <x-widgets.plugin-widget />
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <x-widgets.theme-widget />
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <x-widgets.scheduler-widget />
                </div>

            </div><!--end::Row-->
        </div><!--end::Container-->
    </div><!--end::App Content-->
@endsection
