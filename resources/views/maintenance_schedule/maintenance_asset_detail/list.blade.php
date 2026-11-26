@extends('adminlte::page')

@section('title', 'List Maintenance Asset')

@section('content_header')
@stop

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class='card-header d-flex'>
                    @if ($breadcrumb)
                        {!! $breadcrumb !!}
                    @endif

                    {{-- <input type="hidden" id="maintenance-schedule-uuid" value="{{ $maintenance_schedule->uuid }}"> --}}
                    @if (have_permission('jadwal_maintenance_approve_or_reject') && $maintenance_schedule->status == 3)
                        <div class="d-flex" style="margin-left: auto;">
                            <button type="button" class="btn btn-danger mr-2" id="reject-multiple-maintenance-schedule">
                                <i class="fas fa-times"></i>
                                Reject Maintenance Assets
                            </button>
                            <button type="button" class="btn btn-success" id="approve-multiple-maintenance-schedule">
                                <i class="fas fa-check"></i>
                                Approve Jadwal Pemeliharaan
                            </button>
                        </div>
                    @endif
                </div>
                <br>
                <div class="card-body">
                    {{-- @include('maintenance_schedule.filter') --}}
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

    @include('maintenance_schedule.maintenance_asset_detail.reject-modal')

@stop

@section('css')
@stop

@section('js')
    <script>
        const maintenance_schedule_uuid = "{{ $maintenance_schedule_uuid }}";
    </script>
    <script src="{{ asset('js/page/page-maintenance-asset-list.js?v=1') }}"></script>
    @if (have_permission('jadwal_maintenance_approve_or_reject'))
        <script src="{{ asset('js/page/page-maintenance-asset-list-approval.js?v=1') }}"></script>
    @endif
@stop
