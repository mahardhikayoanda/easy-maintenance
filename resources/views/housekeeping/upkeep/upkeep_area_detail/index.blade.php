@extends('adminlte::page')

@section('title', 'Upkeep Area Detail')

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

                    <button id="download-pdf" class="btn btn-danger btn-md float-right mx-1"><i
                            class="fas fa-file-pdf"></i></button>
                    <button id="download-excel" class="btn btn-success btn-md float-right mx-1"><i
                            class="fas fa-file-excel"></i></button>
                </div>
                <br>
                <div class="card-body">
                    <input type="hidden" id="upkeep-area-uuid" value="{{ $upkeep_area_uuid }}">
                    <br>
                    @if ($upkeep_area != null)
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
                                <td><b>Area</b><br>{{ $upkeep_area->area->name ?? '-' }}</td>
                                <td>
                                    <b>Housekeeping Officer</b>
                                    <br>
                                    @foreach ($upkeep_area->housekeepingOnAreaUpkeep as $housekeeping)
                                        - {{ $housekeeping->housekeeping->name }}
                                        <br>
                                    @endforeach
                                </td>
                                <td><b>Upkeep Type</b><br>{{ $upkeep_schedule->upkeepType->name ?? '-' }}</td>
                                <td><b>Status</b><br>{{ $upkeep_area->upkeep_schedule_area_status ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Start
                                        Time</b><br>{{ \Carbon\Carbon::parse($upkeep_area->start_at)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                                <td><b>End
                                        Time</b><br>{{ \Carbon\Carbon::parse($upkeep_area->finish_at)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                                <td><b>Notes</b><br>{{ $upkeep_area->remark ?? '-' }}</td>
                                <td><b>Created
                                        At</b><br>{{ \Carbon\Carbon::parse($upkeep_area->created_at)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                            </tr>
                        </table>
                    @else
                        <div class="alert alert-info">
                            <h4>Upkeep Area Detail</h4>
                            <p>Select an area from the list below to view detailed information.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($upkeep_area != null)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class='card-header'>
                        <h3 class="card-title">Upkeep Area Activities</h3>
                    </div>
                    <div class="card-body">
                        @if (isset($upkeep_area->upkeepScheduleAreaComplaintInformation))
                            @foreach ($upkeep_area->upkeepScheduleAreaComplaintInformation as $complaint)
                                <div class="mb-3">
                                    <b>Complaint Problem</b><br>
                                    {{ $complaint->problem_note ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <b>Other Information</b><br>
                                    {{ $complaint->other_information ?? '-' }}
                                </div>
                            @endforeach
                        @endif

                        @if (count($upkeep_area->upkeepScheduleAreaReports ?? []) > 0)
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">Check Item</th>
                                    <th width="40%">Remark</th>
                                    <th width="40%">Photo</th>
                                </tr>
                                @foreach ($upkeep_area->upkeepScheduleAreaReports as $report)
                                    @php
                                        $conditions = $report->upkeepReportConditions
                                            ->map(function ($condition) {
                                                return '<span class="' .
                                                    ($condition->is_checked ? 'font-weight-bold' : 'text-muted') .
                                                    '">' .
                                                    $condition->condition .
                                                    '</span>';
                                            })
                                            ->implode(', ');
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $report->checkUpItem->title ?? '-' }}
                                            <br>({!! $conditions !!})<br>
                                        </td>
                                        <td>{{ $report->remark ?? '-' }}</td>
                                        <td class="d-flex gap-2 flex-wrap">
                                            @foreach ($report->upkeepScheduleAreaReportImages as $image)
                                                <image style="max-width: 130px; max-height:130px"
                                                    src="{{ $image->photo->url }}" />
                                            @endforeach
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        @else
                            <div class="text-muted">Tidak ada aktivitas pada area ini.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-area-detail/page-upkeep-area-detail.js?v=1') }}"></script>
@stop
