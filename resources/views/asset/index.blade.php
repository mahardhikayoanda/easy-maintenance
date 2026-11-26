@extends('adminlte::page')

@section('title', 'Aset')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
                @if (have_permission('aset_create'))
                <a href="{{ route('asset.create') }}" class="btn btn-primary btn-md float-right"><i class="fas fa-plus"></i></a>
                @endif
                <button class="btn btn-primary btn-md float-right mx-1 bg-success" id="export_asset"><i class="fas fa-file-excel"></i></button>
            </div>
            <br>
            <div class="card-body">
                @include('asset.filter')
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
    <script src="{{ asset('js/page/page-asset.js?v=6') }}"></script>
@stop
