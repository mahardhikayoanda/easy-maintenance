<div class="row p-2">

    <div class="col-12">
        <div class="form-group">
            <label>Area Location</label>
            <select type="text" class="form-control @error('area_location_uuid') is-invalid @enderror"
                id="area-location-uuid" name="area_location_uuid">
                <option value="">--Choose Site--</option>
                @if (isset($area_location))
                    {!! each_option($area_location, 'name', $area->areaLocation->uuid ?? old('area_location_uuid'), false) !!}
                @endif
            </select>
            @error('area_location_uuid')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                placeholder="Housekeeping Area Name" name="name" value="{{ $area->name ?? old('name') }}">
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Code</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror"
                placeholder="Housekeeping Area Code" name="code" value="{{ $area->code ?? old('code') }}">
            @error('code')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" placeholder="Housekeeping Area Description"
                name="description">{{ $area->description ?? old('description') }}</textarea>
            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    @if (isset($area))
        <input type="hidden" name="version" value="{{ $area->version }}">
    @endif

</div>
