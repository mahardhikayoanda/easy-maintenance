@extends('adminlte::page')

@section('title', 'Housekeeping Area Location')

@section('content_header')
@stop

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class='card-header'>
                    @if ($breadcrumb)
                        {!! $breadcrumb !!}
                    @endif
                    @if (have_permission('housekeeping_area_location_create'))
                        <a href="{{ route('housekeeping.master-data.area-location.create') }}"
                            class="btn btn-primary btn-md float-right"><i class="fas fa-plus"></i></a>
                    @endif
                </div>
                <br>
                <div class="card-body">
                    @include('housekeeping.area_location.filter')
                    <br>
                    <table id="datatable" class="table table-md table-hover dt-responsive nowrap" width="100%">
                        <thead>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/housekeeping/area-location/page-area-location.js?v=1') }}"></script>
@stop
