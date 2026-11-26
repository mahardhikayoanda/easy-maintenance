@extends('adminlte::page')

@section('title', 'Upkeep Schedule Detail')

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
                    @if (have_permission('upkeep_schedule_update'))
                        <a href="{{ route('housekeeping.upkeep-schedule.edit', ['uuid' => $upkeep_schedule->uuid]) }}"
                            class="btn btn-warning btn-md float-right">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Upkeep Schedule Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Upkeep Name:</strong></td>
                                    <td>{{ $upkeep_schedule->upkeep_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Site:</strong></td>
                                    <td>{{ $upkeep_schedule->site->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Housekeeping Officer:</strong></td>
                                    <td>{{ $upkeep_schedule->housekeeping_officer->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Schedule Date:</strong></td>
                                    <td>{{ $upkeep_schedule->schedule_date ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $upkeep_schedule->status->name ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Additional Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Start Time:</strong></td>
                                    <td>{{ $upkeep_schedule->start_time ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>End Time:</strong></td>
                                    <td>{{ $upkeep_schedule->end_time ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td>{{ $upkeep_schedule->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created At:</strong></td>
                                    <td>{{ $upkeep_schedule->created_at ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Updated At:</strong></td>
                                    <td>{{ $upkeep_schedule->updated_at ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
@stop
