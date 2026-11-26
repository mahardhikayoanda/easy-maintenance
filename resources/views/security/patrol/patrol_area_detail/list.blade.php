@extends('adminlte::page')

@section('title', 'Patrol Area Detail')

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

                    @if (have_permission('patrol_schedule_approve_or_reject') && $patrol_schedule->status == 3)
                        <div class="d-flex" style="margin-left: auto;">
                            <button type="button" class="btn btn-danger mr-2" id="reject-multiple-patrol-schedule">
                                <i class="fas fa-times"></i>
                                Reject Patrol Areas
                            </button>
                            <button type="button" class="btn btn-success" id="approve-multiple-patrol-schedule">
                                <i class="fas fa-check"></i>
                                Approve Patrol Schedule
                            </button>
                        </div>
                    @endif
                </div>
                <br>
                <div class="card-body">
                    <table class="table no-border">
                        <tr>
                            <td><b>Patrol Schedule No.</b><br>{{ $patrol_schedule->patrol_no ?? '-' }}</td>
                            <td><b>Site</b><br>{{ $patrol_schedule->site->name ?? '-' }}</td>
                            <td><b>Address</b><br>{{ $patrol_schedule->site->address ?? '-' }}</td>
                            <td><b>Date
                                    Time</b><br>{{ \Carbon\Carbon::parse($patrol_schedule->datetime)->format('d F Y H:i:s') ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td><b>Patrol Type</b><br>{{ $patrol_schedule->patrolType->name ?? '-' }}</td>
                            <td><b>Manager</b><br>{{ $patrol_schedule->manager->name ?? '-' }}</td>
                            <td><b>Status</b><br>{{ $patrol_schedule->patrol_status ?? '-' }}</td>
                            <td><b>Created
                                    At</b><br>{{ \Carbon\Carbon::parse($patrol_schedule->created_at)->format('d F Y H:i:s') ?? '-' }}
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

    @include('security.patrol.patrol_area_detail.reject-modal')
@stop

@section('css')
@stop

@section('js')
    <script>
        const patrol_schedule_uuid = "{{ $patrol_schedule_uuid }}";
    </script>
    <script src="{{ asset('js/page/security/patrol/patrol-area-detail/page-patrol-area-detail-list.js?v=1') }}"></script>
    @if (have_permission('patrol_schedule_approve_or_reject'))
        <script src="{{ asset('js/page/security/patrol/patrol-area-detail/page-patrol-area-detail-list-approval.js?v=1') }}">
        </script>
    @endif
@stop
