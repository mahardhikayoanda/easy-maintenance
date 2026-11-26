@extends('adminlte::page')

@section('title', 'Jadwal Maintenance')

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

                    @if (have_permission('jadwal_maintenance_create'))
                        <a href="{{ route('maintenance-schedule.create') }}" class="btn btn-primary btn-md float-right"><i
                                class="fas fa-plus"></i></a>
                    @endif

                    <button id="download-pdf" class="btn btn-warning btn-md float-right mx-1"><i
                            class="fas fa-file-pdf"></i></button>

                    @if (have_permission('jadwal_maintenance_delete') and in_array(auth()->user()->userRole->role_id, [1, 3]))
                        <button id="delete-by-date-range" class="btn btn-danger btn-md float-right mx-1"><i
                                class="fas fa-trash"></i> Delete by date range</button>
                    @endif
                </div>
                <br>
                <div class="card-body">
                    @include('maintenance_schedule.filter')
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

    @include('maintenance_schedule.delete-by-date-range')
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/page-maintenance-schedule.js?v=2') }}"></script>
@stop
