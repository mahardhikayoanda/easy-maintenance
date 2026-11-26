<div class="row p-2">

    <div class="col-12">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control @error('site_uuid') is-invalid @enderror" id="site-uuid"
                name="site_uuid">
                <option value="">--Choose Site--</option>
                @if (isset($site))
                    {!! each_option($site, 'name', $area_location->site->uuid ?? old('site_uuid'), false) !!}
                @endif
            </select>
            @error('site_uuid')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                placeholder="Area Location Name" name="name" value="{{ $area_location->name ?? old('name') }}">
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Code</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror"
                placeholder="Area Location Code" name="code" value="{{ $area_location->code ?? old('code') }}">
            @error('code')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" placeholder="Area Location Description"
                name="description">{{ $area_location->description ?? old('description') }}</textarea>
            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    @if (isset($area_location))
        <input type="hidden" name="version" value="{{ $area_location->version }}">
    @endif

</div>
