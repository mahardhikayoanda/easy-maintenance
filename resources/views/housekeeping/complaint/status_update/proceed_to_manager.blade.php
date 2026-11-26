@extends('adminlte::page')

@section('title', 'Proceed Housekeeping Complaint to Manager')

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
                <form action="{{ route('housekeeping.complaint.proceed-to-manager', [$complaint->uuid]) }}" method="post"
                    enctype="multipart/form-data" autocomplete="off">
                    <div class="card-body">
                        @method('PUT')
                        @csrf
                        <div class"row">
                            <div class="col-12">
                                <label for='site-uuid'>Complaint No</label>: {{ $complaint->complaint_number }}
                            </div>
                            <div class="col-12">
                                <label for='site-uuid'>Site</label>: {{ $complaint->areaLocation->site->name }}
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
                            <hr>
                            <div class="col-12">
                                <label for='manager-uuid'>Manager</label>
                                <input type="hidden" id="selected-site-uuid"
                                    value="{{ $complaint->areaLocation->site->uuid }}">
                                <input type="hidden" id="selected-manager-uuid" value="{{ old('manager_uuid') }}">
                                <select class="form-control" id="manager-uuid" name="manager_uuid">
                                    <option value=''>--Please select site first--</option>
                                </select>
                                @error('manager_uuid')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" id="submit-data">Proceed To
                            Manager</button>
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
        const datetime = $('#datetime')
        datetime.text(moment.unix(datetime.text()).format("DD/MM/YYYY HH:mm:ss"))
        const manager_uuid = $('#manager-uuid')
        const selected_manager_uuid = $('#selected-manager-uuid')
        const selected_site_uuid = $('#selected-site-uuid')

        $select2ListData({
            html: manager_uuid,
            rowDataFormat: function(dt) {
                return {
                    id: dt.uuid,
                    text: dt.name
                }
            },
            fetchData: {
                urlString: '/housekeeping/site/manager/list',
                queryData: {
                    site_uuid: selected_site_uuid.val()
                }
            },
            selected_value: selected_site_uuid.val()
        })
    </script>
@stop
