<div class"row">
    @if (isset($complaint))
    <div class="col-12">
        <label>Status :</label> {{ $complaint->status_name }}<br>
        <label>Source :</label> {{ $complaint->source_name }}
    </div>
    @endif
    <div class="col-12">
        <label for='site-uuid'>Site</label>
        <select class="form-control  @error('site_uuid') is-invalid @enderror" id="site-uuid" name="site_uuid">
            <option value="">--Please Select Site--</option>
            @foreach ($sites as $site)
            <option value="{{ $site->uuid }}" @if ( (isset($complaint->area->site) and $complaint->area->site->uuid == $site->uuid) or (old('site_uuid') and old('site_uuid') == $site->uuid)) selected @endif>{{ $site->name }}</option>
            @endforeach
        </select>
        @error('site_uuid') <span class="text-danger">{{$message}}</span> @enderror
    </div>
    <div class="col-12">
        <label for='area-uuid'>Area</label>
        <input type="hidden" id="selected-area-uuid" value="{{ $complaint->area->uuid ?? old('area_uuid') }}">
        <select class="form-control  @error('area_uuid') is-invalid @enderror" id="area-uuid" name="area_uuid">
            <option value=''>--Please select site first--</option>
        </select>
        @error('area_uuid') <span class="text-danger">{{$message}}</span> @enderror
    </div>
    <div class="col-12">
        <label for='site-asset-uuid'>Asset</label>
        <input type="hidden" id="selected-asset-uuid" value="{{ $complaint->siteAsset->uuid ?? old('site_asset_uuid') }}">
        <select class="form-control  @error('site_asset_uuid') is-invalid @enderror" id="site-asset-uuid" name="site_asset_uuid">
            <option value="">--Plesase select area first--</option>
        </select>
        @error('site_asset_uuid') <span class="text-danger">{{$message}}</span> @enderror
    </div>
    <div class="col-12">
        <label for='date'>Date & Time</label>
        <input type="text" class="form-control flatpickr-datetime @error('datetime') is-invalid @enderror" name="datetime" value="{{ $complaint->datetime ?? old('datetime') ?? now()->format('U') }}">
        @error('datetime') <span class="text-danger">{{$message}}</span> @enderror
    </div>

    <div class="col-12">
        <label for='name'>Name</label>
        <input type="text" class="form-control @error('applicant_name') is-invalid @enderror" placeholder="Masukan nama" id="name" name="applicant_name" value="{{ $complaint->applicant_name ?? old('name') }}">
        @error('applicant_name') <span class="text-danger">{{$message}}</span> @enderror
    </div>

    <div class="col-12">
        <label for='phone_number'>Phone Number</label>
        <input type="text" class="form-control @error('applicant_phone_number') is-invalid @enderror" placeholder="Masukan Phone Number" id="phone-number" name="applicant_phone_number" value="{{ $complaint->applicant_phone_number ?? old('applicant_phone_number') }}">
        @error('applicant_phone_number') <span class="text-danger">{{$message}}</span> @enderror
    </div>

    <div class="col-12">
        <label for='problem_detail'>Problem Detail</label>
        <textarea class="form-control @error('problem_detail') is-invalid @enderror" placeholder="Masukan Problem Detail" id="problem-detail" name="problem_detail">{{ $complaint->problem_detail ?? old('problem_detail') }}</textarea>
        @error('problem_detail') <span class="text-danger">{{$message}}</span> @enderror
    </div>

    <div class="col-12">
        <label for='special_request'>Special Request</label>
        <textarea class="form-control @error('special_request') is-invalid @enderror" placeholder="Masukan Special Request" id="special-request" name="special_request">{{ $complaint->special_request ?? old('special_request') }}</textarea>
        @error('special_request') <span class="text-danger">{{$message}}</span> @enderror
    </div>


    <div class="mb-1 d-flex flex-column">
        <input type="hidden" id="current-complaint-image" value='{{ json_encode(isset($complaint->image) ? $complaint->image->pluck("uuid")->toArray() : old("complaint_image")) }}'>
        <label class="form-label">Foto Complaint</label>
        <div class="dropzone" id="my-dropzone">
            <div class="dz-preview dz-file-preview">
            </div>
        </div>
    </div>

</div>
