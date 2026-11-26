<div class="row p-2">
    <div class="col-12">

        <div class="form-group">
            <label>Kategori</label>
            <select type="text" class="form-control @error('asset_category_uuid') is-invalid @enderror" id="asset-category-uuid" name="asset_category_uuid">
                @if (isset($asset_category)) {!! each_option($asset_category, 'name', ($maintenance_asset_handling_type->assetCategory->uuid ?? old('asset_category_uuid'))) !!} @endif
            </select>
            @error('asset_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Sub Kategori</label>
            <select type="text" class="form-control @error('asset_sub_category_uuid') is-invalid @enderror" id="asset-sub-category-uuid" name="asset_sub_category_uuid">
                @if (isset($asset_sub_category)) {!! each_option($asset_sub_category, 'name', ($maintenance_asset_handling_type->assetSubCategory->uuid ?? old('asset_sub_category_uuid'))) !!} @endif
            </select>
            @error('asset_sub_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Penanganan</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Masukan nama penanganan" name="name" value="{{$maintenance_asset_handling_type->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>UOM</label>
            <input type="text" class="form-control @error('unit_of_measure') is-invalid @enderror" placeholder="Masukan UOM" name="unit_of_measure" value="{{$maintenance_asset_handling_type->unit_of_measure ?? old('unit_of_measure')}}">
            @error('unit_of_measure') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Kode</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror" placeholder="Masukan kode" name="code" value="{{$maintenance_asset_handling_type->code ?? old('code')}}">
            @error('code') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" class="form-control @error('description') is-invalid @enderror" placeholder="Masukan keterangan" name="description" value="{{$maintenance_asset_handling_type->description ?? old('description')}}">
            @error('description') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div>


