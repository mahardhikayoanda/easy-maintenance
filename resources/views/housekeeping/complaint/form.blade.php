<div class="row">
    <div class="col-6 form-group">
        <label for='complaint_number'>Nama <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('applicant_name') is-invalid @enderror" placeholder="Masukan Nama"
            id="name" name="applicant_name" value="{{ $complaint->applicant_name ?? old('applicant_name') }}">
        @error('applicant_name')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-6 form-group">
        <label for='complaint_number'>Phone Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('applicant_phone_number') is-invalid @enderror"
            placeholder="Masukan Phone Number" id="phone_number" name="applicant_phone_number"
            value="{{ $complaint->applicant_phone_number ?? old('applicant_phone_number') }}">
        @error('applicant_phone_number')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="col-3 form-group">
        <label for='complaint_number'>Site <span class="text-danger">*</span></label>
        <select class="form-control @error('site_uuid') is-invalid @enderror" id="site_uuid" name="site_uuid">
            <option value="">--Please Select Site--</option>
            @foreach ($sites as $site)
                <option value="{{ $site->uuid }}" @selected(isset($complaint) && $complaint->areaLocation->site->uuid == $site->uuid)>
                    {{ $site->name }}</option>
            @endforeach
        </select>
        @error('site_uuid')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-3 form-group">
        <label for='complaint_number'>Area Location <span class="text-danger">*</span></label>
        <select class="form-control @error('area_location_uuid') is-invalid @enderror" id="area_location_uuid"
            name="area_location_uuid">
            <option value="">--Please Select Area Location--</option>
            @isset($complaint->areaLocation)
                @foreach ($area_locations as $area_location)
                    <option value="{{ $area_location->uuid }}" @selected($complaint->areaLocation->uuid == $area_location->uuid)>
                        {{ $area_location->name }}</option>
                @endforeach
            @endisset
        </select>
        @error('area_location_uuid')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-3 form-group">
        <label for='complaint_number'>Area <span class="text-danger">*</span></label>
        <select class="form-control @error('area_uuid') is-invalid @enderror" id="area_uuid" name="area_uuid">
            <option value="">--Please Select Area--</option>
            @isset($complaint->area)
                @foreach ($areas as $area)
                    <option value="{{ $area->uuid }}" @selected($complaint->area->uuid == $area->uuid)>
                        {{ $area->name }}</option>
                @endforeach
            @endisset
        </select>
        @error('area_uuid')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-3 form-group">
        <label for='complaint_number'>Date & Time <span class="text-danger">*</span></label>
        <input type="text" class="form-control flatpickr-datetime @error('datetime') is-invalid @enderror"
            id="datetime" name="datetime"
            value="{{ $complaint->datetime ?? (old('datetime') ?? now()->format('U')) }}">
        @error('datetime')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="col-12 form-group">
        <label for='complaint_number'>Masalah <span class="text-danger">*</span></label>
        <textarea class="form-control @error('problem_detail') is-invalid @enderror"
            placeholder="Deskripsikan masalah yang terjadi" rows="3" id="problem_detail" name="problem_detail">{{ $complaint->problem_detail ?? old('problem_detail') }}</textarea>
        @error('problem_detail')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="col-12 form-group">
        <label for='complaint_number'>Permintaan Khusus</label>
        <textarea class="form-control @error('special_request') is-invalid @enderror"
            placeholder="Deskripsikan permintaan khusus disini" rows="3" id="special_request" name="special_request">{{ $complaint->special_request ?? old('special_request') }}</textarea>
        @error('special_request')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="col-12 form-group">
        <label for='complaint_number'>Tambahkan Foto Komplain</label>
        <input type="hidden" id="current-complaint-image"
            value='{{ json_encode(isset($complaint) ? $complaint->image->pluck('uuid') ?? [] : old('complaint_image') ?? []) }}'>
        <div class="dropzone-wrapper">
            <div class="dropzone" id="my-dropzone">
            </div>
        </div>
    </div>
</div>
