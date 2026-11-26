<div class="row p-2">
    {{-- <div class="col-12">
        <div class="form-group">
            <label>External Area</label>
            <select type="text" class="form-control @error('engineering_area_uuid') is-invalid @enderror"
                id="engineering-area-uuid" name="engineering_area_uuid">
                <option value="">--Choose--</option>
                @if (isset($engineering_area)) {!! each_option($engineering_area, 'name',
                ($area->engineeringArea->uuid ?? old('engineering_area_uuid')),false) !!} @endif
            </select>
            @error('engineering_area_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div> --}}
    
    <div class="col-12">
        <div class="form-group">
            <label>Area Location</label>
            <select type="text" class="form-control @error('area_location_uuid') is-invalid @enderror"
                id="area-location-uuid" name="area_location_uuid"
                data-current-value="{{ $area->areaLocation->uuid ?? '' }}">
                <option value="">--Choose Area Location--</option>
                @foreach ($area_location as $item)
                    <option value="{{ $item->uuid }}"
                        {{ isset($area) && $item->uuid == $area->areaLocation->uuid ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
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
                placeholder="Security Area Name" name="name" value="{{ $area->name ?? old('name') }}">
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Code</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror"
                placeholder="Security Area Code" name="code" value="{{ $area->code ?? old('code') }}">
            @error('code')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" placeholder="Security Area Description"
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
