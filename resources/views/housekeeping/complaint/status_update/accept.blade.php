@extends('adminlte::page')

@section('title', 'Accept Housekeeping Complaint')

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
                </div>
                <form action="{{ route('housekeeping.complaint.accept', [$complaint->uuid]) }}" method="post"
                    enctype="multipart/form-data">
                    <div class="card-body">
                        @method('PUT')
                        @csrf
                        <input type="hidden" id="site_uuid" value="{{ $complaint->areaLocation->site->uuid }}">
                        <input type="hidden" id="site_asset_uuid" value="{{ $complaint->siteAsset->uuid ?? '' }}">
                        <div class"row">
                            <div class="col-12">
                                <label for='site-uuid'>Complaint No</label>: {{ $complaint->complaint_number }}
                            </div>
                            <div class="col-12">
                                <label for='site-uuid'>Site</label>: {{ $complaint->areaLocation->site->name }}
                            </div>
                            <div class="col-12">
                                <label for='manager'>Manager</label>:
                                {{ isset($complaint->manager) ? $complaint->manager->name : '-' }}
                            </div>
                            <div class="col-12">
                                <label for='area-location-uuid'>Area Location</label>: {{ $complaint->areaLocation->name }}
                            </div>
                            <div class="col-12">
                                <label for='area-uuid'>Area</label>: {{ $complaint->area->name }}
                            </div>
                            <div class="col-12">
                                <label for='date'>Date & Time</label>: <labe id='datetime'>{{ $complaint->datetime }}
                                </labe>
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
                            <div class="col-12 col-lg-6">
                                <label>Masalah</label>
                                <textarea type="text" class="form-control" name="problem_note" rows=5>{{ old('problem_note') ?? $complaint->problem_detail }}</textarea>
                            </div>
                            <div class="col-12 col-lg-6">
                                <label>Informasi Lainnya</label>
                                <textarea type="text" class="form-control" name="other_information" rows=5>{{ old('other_information') ?? $complaint->special_request }}</textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Housekeeping Staff</label>
                                    <select type="text" class="form-control @error('technicians') is-invalid @enderror"
                                        id="housekeeping" name="technicians[]" multiple="multiple" style="width:100%">

                                        @if (old('technicians'))
                                            @foreach (App\Models\User::whereIn('uuid', old('technicians'))->get() as $row)
                                                <option value="{{ $row->uuid }}" selected>{{ $row->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('technicians')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Tanggal & Waktu Upkeep</label>
                                    <input type="text"
                                        class="flatpickr-datetime form-control @error('datetime') is-invalid @enderror"
                                        placeholder="Masukkan Tanggal & Waktu" name="datetime"
                                        value="{{ isset($upkeep_schedule) ? $upkeep_schedule->datetime : old('datetime') }}">
                                    @error('datetime')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success float-right" id="submit-data">Accept</button>
                        <a href="{{ route('housekeeping.complaint.show', [$complaint->uuid]) }}"
                            class="btn btn-default float-right mr-1">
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
    <script>
        const housekeeping = $('#housekeeping')
        const site_uuid = $('#site_uuid')
        $select2ListData({
            html: housekeeping,
            rowDataFormat: function(dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/user/get-housekeeping',
                queryData: {
                    site_uuid: site_uuid.val(),
                    absent_datetime: calibrateUnix((new Date().valueOf() / 1000).toFixed(0))
                }
            }
        })
    </script>
@stop
