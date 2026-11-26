<div class="row p-2">
    <div class="col-12">

        <div class="form-group">
            <label>Kategori Aset</label>
            <select type="text" class="form-control @error('asset_category_uuid') is-invalid @enderror" id="asset-category-uuid" name="asset_category_uuid">
            @if (isset($asset_category)) {!! each_option($asset_category, 'name', ($asset_sub_category->assetCategory->uuid ?? old('asset_category_uuid'))) !!} @endif
            </select>
            @error('asset_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Nama Sub Kategori Aset</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Masukan nama sub kategori aset" name="name" value="{{$asset_sub_category->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Kode</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror" placeholder="Masukan Kode" name="code" value="{{$asset_sub_category->code ?? old('code')}}">
            @error('code') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" class="form-control @error('description') is-invalid @enderror" placeholder="Masukan keterangan" name="description" value="{{$asset_sub_category->description ?? old('description')}}">
            @error('description') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div>

