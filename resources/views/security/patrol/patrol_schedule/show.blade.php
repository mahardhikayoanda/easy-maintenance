@extends('adminlte::page')

@section('title', 'Patrol Schedule Detail')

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
                    @if (have_permission('patrol_schedule_update'))
                        <a href="{{ route('security.patrol-schedule.edit', ['uuid' => $patrol_schedule->uuid]) }}"
                            class="btn btn-warning btn-md float-right">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Patrol Schedule Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Patrol Name:</strong></td>
                                    <td>{{ $patrol_schedule->patrol_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Site:</strong></td>
                                    <td>{{ $patrol_schedule->site->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Security Officer:</strong></td>
                                    <td>{{ $patrol_schedule->security_officer->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Schedule Date:</strong></td>
                                    <td>{{ $patrol_schedule->schedule_date ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $patrol_schedule->status->name ?? '-' }}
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
                                    <td>{{ $patrol_schedule->start_time ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>End Time:</strong></td>
                                    <td>{{ $patrol_schedule->end_time ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td>{{ $patrol_schedule->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created At:</strong></td>
                                    <td>{{ $patrol_schedule->created_at ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Updated At:</strong></td>
                                    <td>{{ $patrol_schedule->updated_at ?? '-' }}</td>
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
