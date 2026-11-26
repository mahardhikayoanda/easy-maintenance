@extends('adminlte::page')

@section('title', 'Upkeep Area Detail')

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
                    @if (have_permission('upkeep_schedule_approve_or_reject') && $upkeep_schedule->status == 3)
                        <div class="d-flex" style="margin-left: auto;">
                            <button type="button" class="btn btn-danger mr-2" id="reject-multiple-upkeep-schedule">
                                <i class="fas fa-times"></i>
                                Reject Upkeep Areas
                            </button>
                            <button type="button" class="btn btn-success" id="approve-multiple-upkeep-schedule">
                                <i class="fas fa-check"></i>
                                Approve Upkeep Schedule
                            </button>
                        </div>
                    @endif
                </div>
                <br>
                <div class="card-body">
                    <table class="table no-border">
                        <tr>
                            <td><b>Upkeep Schedule No.</b><br>{{ $upkeep_schedule->upkeep_no ?? '-' }}</td>
                            <td><b>Site</b><br>{{ $upkeep_schedule->site->name ?? '-' }}</td>
                            <td><b>Address</b><br>{{ $upkeep_schedule->site->address ?? '-' }}</td>
                            <td><b>Date
                                    Time</b><br>{{ \Carbon\Carbon::parse($upkeep_schedule->datetime)->format('d F Y H:i:s') ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td><b>Upkeep Type</b><br>{{ $upkeep_schedule->upkeepType->name ?? '-' }}</td>
                            <td><b>Manager</b><br>{{ $upkeep_schedule->manager->name ?? '-' }}</td>
                            <td><b>Status</b><br>{{ $upkeep_schedule->upkeep_status ?? '-' }}</td>
                            <td><b>Created
                                    At</b><br>{{ \Carbon\Carbon::parse($upkeep_schedule->created_at)->format('d F Y H:i:s') ?? '-' }}
                            </td>
                        </tr>
                    </table>
                    <br>
                    <table id="datatable" class="table table-md table-hover dt-responsive nowrap" width="100%">
                        <thead>
                        </thead>
                        <tbody>
                            <!-- Data will be populated by DataTables -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if (have_permission('upkeep_schedule_approve_or_reject'))
        @include('housekeeping.upkeep.upkeep_area_detail.reject-modal')
    @endif
@stop

@section('css')
@stop

@section('js')
    <script>
        const upkeep_schedule_uuid = "{{ $upkeep_schedule_uuid }}";
    </script>
    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-area-detail/page-upkeep-area-detail-list.js?v=1') }}">
    </script>
    @if (have_permission('upkeep_schedule_approve_or_reject'))
        <script
            src="{{ asset('js/page/housekeeping/upkeep/upkeep-area-detail/page-upkeep-area-detail-list-approval.js?v=1') }}">
        </script>
    @endif
@stop
