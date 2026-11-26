<div class="row">

    <div class="col-12">

        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control @error('site_uuid') is-invalid @enderror" id="site-uuid" name="site_uuid">
                <option value="">--Choose--</option>
                @if (isset($site)) {!! each_option($site, 'name', ($handling_type_template->site->uuid ?? old('site_uuid')),false) !!} @endif
            </select>
            @error('site_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Kategori Aset</label>
            <select type="text" class="form-control @error('asset_category_uuid') is-invalid @enderror" id="asset-category-uuid" name="asset_category_uuid">
                <option value="">--Choose--</option>
                @if (isset($asset_category)) {!! each_option($asset_category, 'name', ($handling_type_template->assetCategory->uuid ?? old('asset_category_uuid')),false) !!} @endif
            </select>
            @error('asset_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Sub Kategori</label>
            <select type="text" class="form-control @error('asset_sub_category_uuid') is-invalid @enderror" id="asset-sub-category-uuid" name="asset_sub_category_uuid">
                <option value="">--Choose--</option>
                @if (isset($asset_sub_category)) {!! each_option($asset_sub_category, 'name', ($handling_type_template->assetSubCategory->uuid ?? old('asset_sub_category_uuid')),false) !!} @endif
            </select>
            @error('asset_sub_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Nama Template</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Nama template pengecekan" name="name" value="{{$handling_type_template->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Kode Template</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror" placeholder="Masukkan kode template pengecekan" name="code" value="{{$handling_type_template->code ?? old('code')}}">
            @error('code') <span class="text-danger">{{$message}}</span> @enderror
        </div>

    </div>
</div>

