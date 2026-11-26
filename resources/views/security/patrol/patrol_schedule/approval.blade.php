@extends('adminlte::page')

@section('title', 'Patrol Schedule Approval')

@section('content_header')
@stop

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class='card-header'>
                    <input type="hidden" id="patrol-schedule-uuid" value="{{ $patrol_schedule->uuid }}">

                    <button id="download-pdf" class="btn btn-danger btn-md float-right mx-1"><i
                            class="fas fa-file-pdf"></i></button>
                    <button id="download-excel" class="btn btn-success btn-md float-right mx-1"><i
                            class="fas fa-file-excel"></i></button>
                    @if ($breadcrumb)
                        {!! $breadcrumb !!}
                    @endif
                </div>
                <br>
                <div class="card-body">
                    <input type="hidden" id="patrol-schedule-uuid" value="{{ $patrol_schedule->uuid }}">
                    <br>
                    @if ($patrol_schedule != null)
                        <table class="table no-border">
                            <tr>
                                <td><b>Patrol No.</b><br>{{ $patrol_schedule->patrol_no ?? '-' }}</td>
                                <td><b>Site</b><br>{{ $patrol_schedule->site->name ?? '-' }}</td>
                                <td><b>Address</b><br>{{ $patrol_schedule->site->address ?? '-' }}</td>
                                <td><b>Date
                                        Time</b><br>{{ Carbon\Carbon::parse($patrol_schedule->datetime)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                            </tr>
                            <tr>
                                <td><b>Patrol Type</b><br>{{ $patrol_schedule->patrolType->name ?? '-' }}</td>
                                <td><b>Manager</b><br>{{ $patrol_schedule->manager->name ?? '-' }}</td>
                                <td><b>Status</b><br>{{ $patrol_schedule->patrol_status ?? '-' }}</td>
                                <td><b>Created
                                        At</b><br>{{ Carbon\Carbon::parse($patrol_schedule->created_at)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                            </tr>
                        </table>
                        <br>
                        <h4>Patrol Areas</h4>
                        @foreach ($patrol_schedule->patrolScheduleAreas as $patrol_area)
                            <div class="card mb-3 border">
                                <div class="card-header">
                                    <h5>{{ $patrol_area->area->name ?? '-' }}</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm no-border">
                                        <tr>
                                            <td><b>Security
                                                    Officer</b><br>{{ $patrol_area->securityOnAreaPatrol->first()->security->name ?? '-' }}
                                            </td>
                                            <td><b>Area
                                                    Status</b><br>{{ $patrol_area->patrol_schedule_area_status ?? '-' }}
                                            </td>
                                            <td><b>Start
                                                    Time</b><br>{{ Carbon\Carbon::parse($patrol_area->start_at)->format('d F Y H:i:s') ?? '-' }}
                                            </td>
                                            <td><b>Finish
                                                    Time</b><br>{{ $patrol_area->finish_at != null ? Carbon\Carbon::parse($patrol_area->finish_at)->format('d F Y H:i:s') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4">
                                                <b>Remark</b><br>
                                                {{ $patrol_area->remark ?? 'Tidak ada catatan' }}
                                            </td>
                                        </tr>
                                        @if (isset($patrol_area->pending_remark))
                                            <tr>
                                                <td colspan="4">
                                                    <b>Pending Remark</b><br>
                                                    {{ $patrol_area->pending_remark }}
                                                </td>
                                            </tr>
                                        @endif
                                        @if (isset($patrol_area->patrolScheduleAreaComplaintInformation))
                                            @foreach ($patrol_area->patrolScheduleAreaComplaintInformation as $complaint)
                                                <tr>
                                                    <td colspan="2">
                                                        <b>Complaint Problem</b><br>
                                                        {{ $complaint->problem_note ?? '-' }}
                                                    </td>
                                                    <td colspan="2">
                                                        <b>Other Information</b><br>
                                                        {{ $complaint->other_information ?? '-' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </table>
                                    @if (count($patrol_area->patrolScheduleAreaReports) > 0)
                                        <br>
                                        <table class="table table-sm">
                                            <tr>
                                                <th width="20%">Check Item</th>
                                                <th width="40%">Remark</th>
                                                <th width="40%">Photo</th>
                                            </tr>
                                            @foreach ($patrol_area->patrolScheduleAreaReports as $report)
                                                <tr>
                                                    <td>{{ $report->checkUpItem->title ?? '-' }}<br>({{ $report->checkUpItem->description ?? '-' }})<br></td>
                                                    <td>{{ $report->remark ?? '-' }}</td>
                                                    <td class="d-flex gap-2">
                                                        @foreach ($report->patrolScheduleAreaReportImages as $image)
                                                            <image style="max-width: 130px; max-height:130px" src="{{ $image->photo->url }}" />
                                                        @endforeach
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <hr>
                        <form action="{{ route('security.patrol-schedule.approve-reject', $patrol_schedule->uuid) }}"
                            method="post" enctype="multipart/form-data" id="approve-reject-form">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <input type="hidden" name="patrol_schedule_uuid" value="{{ $patrol_schedule->uuid }}"
                                    id="patrol_schedule_uuid">
                                <input type="hidden" name="version" value="{{ $patrol_schedule->version }}"
                                    id="version">
                                <input type="hidden" name="is_approved" value="false" id="is_approved">
                                <div class="col-12">
                                    <label for='reject_remark'>Reject Remark</label>
                                    <textarea class="form-control @error('reject_remark') is-invalid @enderror m-2" rows="10"
                                        placeholder="Masukan alasan penolakan (tidak perlu diisi bila approve)" id="reject-remark" name="reject_remark">{{ old('reject_remark') }}</textarea>
                                    @error('reject_remark')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <button type="button" class="btn btn-success float-right m-2"
                                        id="approve">Approve</button>
                                    <button type="button" class="btn btn-danger float-right m-2"
                                        id="reject">Reject</button>
                                </div>
                            </div>
                        </form>

                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/security/patrol/patrol-schedule/page-patrol-schedule-approval.js?v=1') }}"></script>
@stop
