<div class="row p-2">

    <div class="col-12 col-md-6">

        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control @error('site_uuid') is-invalid @enderror" id="site-uuid" name="site_uuid">
                <option value="">--Choose--</option>
                @if (isset($site)) {!! each_option($site, 'name', ($asset->site->uuid ?? old('site_uuid')),false) !!} @endif
            </select>
            @error('site_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Kategori Aset</label>
            <select type="text" class="form-control @error('asset_category_uuid') is-invalid @enderror" id="asset-category-uuid" name="asset_category_uuid">
                <option value="">--Choose--</option>
                @if (isset($asset_category)) {!! each_option($asset_category, 'name', ($asset->assetCategory->uuid ?? old('asset_category_uuid')),false) !!} @endif
            </select>
            @error('asset_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Sub Kategori</label>
            <select type="text" class="form-control @error('asset_sub_category_uuid') is-invalid @enderror" id="asset-sub-category-uuid" name="asset_sub_category_uuid">
                <option value="">--Choose--</option>
                @if (isset($asset_sub_category)) {!! each_option($asset_sub_category, 'name', ($asset->assetSubCategory->uuid ?? old('asset_sub_category_uuid')),false) !!} @endif
            </select>
            @error('asset_sub_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Merk Aset</label>
            <select type="text" class="form-control @error('asset_brand_uuid') is-invalid @enderror" id="asset-brand-uuid" name="asset_brand_uuid">
                <option value="">--Choose--</option>
                @if (isset($asset_brand)) {!! each_option($asset_brand, 'name', ($asset->assetBrand->uuid ?? old('asset_brand_uuid')),false) !!} @endif
            </select>
            @error('asset_brand_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        {{--  <div class="form-group">
            <label>Template Pengecekan</label>
            <select type="text" class="form-control @error('handling_type_template_uuid') is-invalid @enderror" id="handling-type-template-uuid" name="handling_type_template_uuid">
                <option value="">--Choose--</option>
                <option value="-99" @if(isset($asset) and $asset->handling_type_template_id == -99) selected @endif>Kategori</option>
                <option value="-97" @if(isset($asset) and $asset->handling_type_template_id == -98) selected @endif>Template</option>
                @if (isset($handling_type_template)) {!! each_option($handling_type_template, 'name', ($asset->handlingTypeTemplate->uuid ?? old('handling_type_template_uuid')),false) !!} @endif
            </select>
            @error('handling_type_template_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>  --}}


    </div>
    <div class="col-12 col-md-6">
        <div class="form-group">
            <label>Nama Aset</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Masukan nama aset" name="name" value="{{$asset->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Tipe Aset</label>
            <input type="text" class="form-control @error('asset_type') is-invalid @enderror" placeholder="Masukan Kode" name="asset_type" value="{{$asset->asset_type ?? old('asset_type')}}">
            @error('asset_type') <span class="text-danger">{{$message}}</span> @enderror
        </div>


        <div class="form-group">
            <label>Lokasi Aset</label>
            <input type="text" class="form-control @error('asset_location') is-invalid @enderror" placeholder="Masukan lokasi aset" name="asset_location" value="{{$asset->asset_location ?? old('asset_location')}}">
            @error('asset_location') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Serial Number</label>
            <input type="text" class="form-control @error('serial_number') is-invalid @enderror" placeholder="Masukan Nomor Seri" name="serial_number" value="{{$asset->serial_number ?? old('serial_number')}}">
            @error('serial_number') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Capacity</label>
            <input type="text" class="form-control @error('capacity') is-invalid @enderror" placeholder="Masukan kapasitas" name="capacity" value="{{$asset->capacity ?? old('capacity')}}">
            @error('capacity') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" class="form-control @error('description') is-invalid @enderror" placeholder="Masukan keterangan" name="description" value="{{$asset->description ?? old('description')}}">
            @error('description') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div>
