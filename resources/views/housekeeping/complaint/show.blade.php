@extends('adminlte::page')

@section('title', 'Detail Housekeeping Complaint')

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
                    <h5 class="float-right">{{ $complaint->status_name ?? '-' }}<br><small class="float-right">source :
                            Housekeeping</small></h5>
                </div>
                <div class="card-body">
                    @if ($complaint->status == 4)
                        <div class"row">
                            <div class="col-12">
                                <label>Reject Reason</label>
                                <textarea class="form-control" disabled>{{ $complaint->reject_reason }}</textarea>
                            </div>
                        </div>
                        <hr>
                    @endif
                    <div class="row">
                        <div class="col-12">
                            <label for='site-uuid'>Complaint No</label>: {{ $complaint->complaint_number ?? '-' }}
                        </div>
                        <div class="col-12">
                            <label for='site-uuid'>Site</label>: {{ $complaint->areaLocation->site->name ?? '-' }}
                        </div>
                        <div class="col-12">
                            <label for='manager'>Manager</label>:
                            {{ isset($complaint->manager) ? $complaint->manager->name : '-' }}
                        </div>
                        <div class="col-12">
                            <label for='area-location-uuid'>Area Location</label>:
                            {{ $complaint->areaLocation->name ?? '-' }}
                        </div>
                        <div class="col-12">
                            <label for='area-uuid'>Area</label>: {{ $complaint->area->name ?? '-' }}
                        </div>
                        <div class="col-12">
                            <label for='date'>Date & Time</label>: <label
                                id='datetime'>{{ $complaint->datetime ?? '-' }}</label>
                        </div>

                        <div class="col-12">
                            <label for='name'>Name</label>: {{ $complaint->applicant_name ?? '-' }}
                        </div>

                        <div class="col-12">
                            <label for='phone_number'>Phone Number</label>: {{ $complaint->applicant_phone_number ?? '-' }}
                        </div>

                        <div class="col-12">
                            <hr>
                        </div>

                        <div class="col-12 mb-1">
                            <label for='problem_detail' class="mb-0">Problem Detail</label><br>
                            {{ $complaint->problem_detail ?? '-' }}
                        </div>

                        <div class="col-12">
                            <label for='special_request' class="mb-0">Special Request</label><br>
                            {{ $complaint->special_request ?? '-' }}
                        </div>

                        <div class="col-12">
                            <hr>
                        </div>

                        <div class="col-12">
                            <label>Gambar Komplain</label>
                            <div class="row">
                                @foreach ($complaint->image as $image)
                                    <div class="col-12 col-md-3">
                                        <a href="{{ $image->url }}"><img src='{{ $image->url }}' width='100%' /></a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer">
                    @if (have_permission('housekeeping_complaint_accept_and_reject') and $complaint->status == 2)
                        <a href="{{ route('housekeeping.complaint.accept-or-reject.form', [$complaint->uuid, 'type' => 'accept']) }}"
                            class="btn btn-success float-right m-1">Accept</a>
                        <a href="{{ route('housekeeping.complaint.accept-or-reject.form', [$complaint->uuid, 'type' => 'reject']) }}"
                            class="btn btn-danger float-right m-1 text-light">Reject</a>
                    @endif
                    @if (have_permission('housekeeping_complaint_proceed_to_manager') and $complaint->status == 1)
                        <a href="{{ route('housekeeping.complaint.proceed-to-manager.form', [$complaint->uuid]) }}"
                            class="btn btn-info float-right m-1 text-light">Proceed To Manager</a>
                    @endif
                    {{-- @if (have_permission('housekeeping_complaint_update') and $complaint->status == 1)
                        <a href="{{ route('housekeeping.complaint.edit', [$complaint->uuid]) }}"
                            class="btn btn-primary float-right m-1">Edit</a>
                    @endif --}}
                    <a href="{{ route('housekeeping.complaint.index') }}" class="btn btn-default float-right m-1">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')
    <script>
        const datetime = $('#datetime')
        if (datetime.text() && datetime.text() !== '-') {
            datetime.text(moment.unix(datetime.text()).format("DD/MM/YYYY HH:mm:ss"))
        }
    </script>
@stop
