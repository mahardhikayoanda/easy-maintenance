@extends('adminlte::page')

@section('title', 'Upkeep Schedule Approval')

@section('content_header')
@stop

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class='card-header'>
                    <input type="hidden" id="upkeep-schedule-uuid" value="{{ $upkeep_schedule->uuid }}">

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
                    <input type="hidden" id="upkeep-schedule-uuid" value="{{ $upkeep_schedule->uuid }}">
                    <br>
                    @if ($upkeep_schedule != null)
                        <table class="table no-border">
                            <tr>
                                <td><b>Upkeep No.</b><br>{{ $upkeep_schedule->upkeep_no ?? '-' }}</td>
                                <td><b>Site</b><br>{{ $upkeep_schedule->site->name ?? '-' }}</td>
                                <td><b>Address</b><br>{{ $upkeep_schedule->site->address ?? '-' }}</td>
                                <td><b>Date
                                        Time</b><br>{{ Carbon\Carbon::parse($upkeep_schedule->datetime)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                            </tr>
                            <tr>
                                <td><b>Upkeep Type</b><br>{{ $upkeep_schedule->upkeepType->name ?? '-' }}</td>
                                <td><b>Manager</b><br>{{ $upkeep_schedule->manager->name ?? '-' }}</td>
                                <td><b>Status</b><br>{{ $upkeep_schedule->upkeep_status ?? '-' }}</td>
                                <td><b>Created
                                        At</b><br>{{ Carbon\Carbon::parse($upkeep_schedule->created_at)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                            </tr>
                        </table>
                        <br>
                        <h4>Upkeep Areas</h4>
                        @foreach ($upkeep_schedule->upkeepScheduleAreas as $upkeep_area)
                            <div class="card mb-3 border">
                                <div class="card-header">
                                    <h5>{{ $upkeep_area->area->name ?? '-' }}</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm no-border">
                                        <tr>
                                            <td><b>Housekeeping
                                                    Officer</b><br>{{ $upkeep_area->housekeepingOnAreaUpkeep->first()->housekeeping->name ?? '-' }}
                                            </td>
                                            <td><b>Area
                                                    Status</b><br>{{ $upkeep_area->upkeep_schedule_area_status ?? '-' }}
                                            </td>
                                            <td><b>Start
                                                    Time</b><br>{{ Carbon\Carbon::parse($upkeep_area->start_at)->format('d F Y H:i:s') ?? '-' }}
                                            </td>
                                            <td><b>Finish
                                                    Time</b><br>{{ $upkeep_area->finish_at != null ? Carbon\Carbon::parse($upkeep_area->finish_at)->format('d F Y H:i:s') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4">
                                                <b>Remark</b><br>
                                                {{ $upkeep_area->remark ?? 'Tidak ada catatan' }}
                                            </td>
                                        </tr>
                                        @if (isset($upkeep_area->pending_remark))
                                            <tr>
                                                <td colspan="4">
                                                    <b>Pending Remark</b><br>
                                                    {{ $upkeep_area->pending_remark }}
                                                </td>
                                            </tr>
                                        @endif
                                        @if (isset($upkeep_area->upkeepScheduleAreaComplaintInformation))
                                            @foreach ($upkeep_area->upkeepScheduleAreaComplaintInformation as $complaint)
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
                                    @if (count($upkeep_area->upkeepScheduleAreaReports) > 0)
                                        <br>
                                        <table class="table table-sm">
                                            <tr>
                                                <th width="20%">Check Item</th>
                                                <th width="40%">Remark</th>
                                                <th width="40%">Photo</th>
                                            </tr>
                                            @foreach ($upkeep_area->upkeepScheduleAreaReports as $report)
                                                <tr>
                                                    <td>{{ $report->checkUpItem->title ?? '-' }}<br>({{ $report->checkUpItem->description ?? '-' }})<br></td>
                                                    <td>{{ $report->remark ?? '-' }}</td>
                                                    <td class="d-flex gap-2">
                                                        @foreach ($report->upkeepScheduleAreaReportImages as $image)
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
                        <form action="{{ route('housekeeping.upkeep-schedule.approve-reject', $upkeep_schedule->uuid) }}"
                            method="post" enctype="multipart/form-data" id="approve-reject-form">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <input type="hidden" name="upkeep_schedule_uuid" value="{{ $upkeep_schedule->uuid }}"
                                    id="upkeep_schedule_uuid">
                                <input type="hidden" name="version" value="{{ $upkeep_schedule->version }}"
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
    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-schedule/page-upkeep-schedule-approval.js?v=1') }}"></script>
@stop
