@extends('adminlte::page')

@section('title', 'Jadwal Maintenance')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif


                <button id="download-pdf" class="btn btn-danger btn-md float-right mx-1"><i class="fas fa-file-pdf"></i></button>
            </div>
            <br>
            <input type="hidden" value="{{ $site_asset->uuid }}" id="site_asset_uuid">
            <div class="card-body">
                @include('asset.history.filter')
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
    <script src="{{ asset('js/page/page-asset-history.js?v=1') }}"></script>
@stop
