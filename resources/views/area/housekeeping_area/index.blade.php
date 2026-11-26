@extends('adminlte::page')

@section('title', 'Area Housekeeping Area')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                <input type="hidden" value="{{ $area->uuid }}" id="area-uuid">
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
                @if (have_permission('area_edit'))
                <button id="add-area-housekeeping-area" class="btn btn-primary btn-md float-right"><i class="fas fa-plus"></i></button>
                @endif
            </div>
            <br>
            <div class="card-body">
                {{-- @include('area.housekeeping_area.filter') --}}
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

@include('area.housekeeping_area.modal')
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/page-area-housekeeping-area.js?v=6') }}"></script>
@stop
