@extends('adminlte::page')

@section('title', 'Patrol Area Detail')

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
                    <input type="hidden" id="patrol-area-uuid" value="{{ $patrol_area_uuid }}">
                    <br>
                    @if ($patrol_area != null)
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
                                <td><b>Area</b><br>{{ $patrol_area->area->name ?? '-' }}</td>
                                <td>
                                    <b>Security Officer</b>
                                    <br>
                                    @foreach ($patrol_area->securityOnAreaPatrol as $security)
                                        - {{ $security->security->name }}
                                        <br>
                                    @endforeach
                                </td>
                                <td><b>Patrol Type</b><br>{{ $patrol_schedule->patrolType->name ?? '-' }}</td>
                                <td><b>Status</b><br>{{ $patrol_area->patrol_schedule_area_status ?? '-' }}</td>
                            </tr>
                            <tr>
                                {{-- {{ dd($patrol_area) }} --}}
                                <td><b>Start
                                        Time</b><br>{{ \Carbon\Carbon::parse($patrol_area->start_at)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                                <td><b>End
                                        Time</b><br>{{ \Carbon\Carbon::parse($patrol_area->finish_at)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                                <td><b>Notes</b><br>{{ $patrol_area->remark ?? '-' }}</td>
                                <td><b>Created
                                        At</b><br>{{ \Carbon\Carbon::parse($patrol_area->created_at)->format('d F Y H:i:s') ?? '-' }}
                                </td>
                            </tr>
                        </table>
                    @else
                        <div class="alert alert-info">
                            <h4>Patrol Area Detail</h4>
                            <p>Select an area from the list below to view detailed information.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($patrol_area != null)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class='card-header'>
                        <h3 class="card-title">Patrol Area Activities</h3>
                    </div>
                    <div class="card-body">
                        @if (isset($patrol_area->patrolScheduleAreaComplaintInformation))
                            @foreach ($patrol_area->patrolScheduleAreaComplaintInformation as $complaint)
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

                        @if (count($patrol_area->patrolScheduleAreaReports ?? []) > 0)
                            <table class="table table-sm">
                                <tr>
                                    <th width="20%">Check Item</th>
                                    <th width="40%">Remark</th>
                                    <th width="40%">Photo</th>
                                </tr>
                                @foreach ($patrol_area->patrolScheduleAreaReports as $report)
                                    @php
                                        $conditions = $report->patrolReportConditions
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
                                            @foreach ($report->patrolScheduleAreaReportImages as $image)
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
    <script src="{{ asset('js/page/security/patrol/patrol-area-detail/page-patrol-area-detail.js?v=1') }}"></script>
@stop
