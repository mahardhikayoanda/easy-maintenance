@extends('adminlte::page')

@section('title', 'Reject Complaint')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
            </div>
            <form action="{{ route('complaint.accept-or-reject.reject', [$complaint->uuid]) }}" method="post" enctype="multipart/form-data">
                <div class="card-body">
                    @method('PUT')
                    @csrf
                    <div class"row">
                        <div class="col-12">
                            <label for='site-uuid'>Complaint No</label>: {{ $complaint->complaint_number }}
                        </div>
                        <div class="col-12">
                            <label for='site-uuid'>Site</label>: {{ $complaint->area->site->name }}
                        </div>
                        <div class="col-12">
                            <label for='area-uuid'>Manager</label>: {{ (isset($complaint->manager)) ? $complaint->manager->name : '-' }}
                        </div>
                        <div class="col-12">
                            <label for='area-uuid'>Area</label>: {{ $complaint->area->name }}
                        </div>
                        <div class="col-12">
                            <label for='site-asset-uuid'>Asset</label>: {{ $complaint->siteAsset->name }}
                        </div>
                        <div class="col-12">
                            <label for='date'>Date & Time</label>: <labe id='datetime'>{{ $complaint->datetime }}</labe>
                        </div>

                        <div class="col-12">
                            <label for='name'>Name</label>: {{ $complaint->applicant_name }}
                        </div>

                        <div class="col-12">
                            <label for='phone_number'>Phone Number</label>: {{ $complaint->applicant_phone_number }}
                        </div>
                        <hr>
                        <div class="col-12">
                            <label for='problem_detail'>Problem Detail</label><br>
                            {{ $complaint->problem_detail }}
                        </div>

                        <div class="col-12">
                            <label for='special_request'>Special Request</label><br>
                            {{ $complaint->special_request }}
                        </div>
                        <hr>
                        <label>Gambar Komplain</label>
                        <div class="row">
                            @foreach ($complaint->image as $image)
                            <div class="col-12 col-md-3">
                                <a href="{{ $image->url }}"><img src='{{ $image->url }}' width='100%' /></a>
                            </div>
                            @endforeach
                        </div>

                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <label for='special_request'>Reject Remark</label>
                            <textarea class="form-control @error('special_request') is-invalid @enderror"
                                rows="10"
                                placeholder="Masukan alasan penolakan" id="reject-reason"
                                name="reject_reason">{{ old('reject_reason') }}</textarea>
                            @error('special_request') <span class="text-danger">{{$message}}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-danger float-right" id="submit-data">Reject</button>
                    <a href="{{route('complaint.show',[$complaint->uuid])}}" class="btn btn-default float-right mr-1">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('css')
@stop

@section('js')
@stop
