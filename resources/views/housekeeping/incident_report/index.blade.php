@extends('adminlte::page')

@section('title', 'Laporan Kejadian')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @csrf
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <br>
            <div class="card-body">
                @include('housekeeping.incident_report.filter')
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
    <script src="{{ asset('js/page/housekeeping/incident/page-housekeeping-incident-report.js?v=1') }}"></script>
@stop
