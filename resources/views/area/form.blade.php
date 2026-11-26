<div class="row p-2">

    <div class="col-12">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control group-filter @error('site_uuid') is-invalid @enderror"
                id="area-uuid" name="site_uuid">
                <option value="">--Choose--</option>
                @if (isset($site)) {!! each_option($site, 'name',
                ($area->site->uuid ?? old('site_uuid')),false) !!} @endif
            </select>
            @error('site_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Area"
                name="name" value="{{$area->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Code</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror" placeholder="Kode Area"
                name="code" value="{{$area->code ?? old('code')}}">
            @error('code') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Detail Location</label>
            <textarea class="form-control @error('detail_location') is-invalid @enderror" placeholder="Detail Lokasi"
                name="detail_location">{{$area->detail_location ?? old('detail_location')}}</textarea>
            @error('code') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>


</div>
