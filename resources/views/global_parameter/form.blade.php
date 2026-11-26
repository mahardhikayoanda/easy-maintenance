<div class="row p-2">
    <div class="col-12 col-md-4 float-right">
        <label for="upload-image">Logo Merk</label>
        <input type="file" id="upload-image" name='image' class="form-control @error('image') is-invalid @enderror"/>
        @error('image')<span class="text-danger">{{$message}}</span> @enderror
        <img id="preview-image" src="{{ (isset($site) and isset($site->photo)) ? $site->photo->generateUrl()->url : asset('img/no_picture.png') }}" alt="your image" width="100%" />
    </div>

    <div class="col-12 col-md-8">
        <div class="form-group">
            <label>Kategori Site</label>
            <select type="text" class="form-control @error('site_category_uuid') is-invalid @enderror" id="site-category-uuid" name="site_category_uuid">
                @if (isset($site_category)) {!! each_option($site_category, 'name', ($site->siteCategory->uuid ?? old('site_category_uuid'))) !!} @endif
            </select>
            @error('site_category_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Nama Site</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Masukan nama site" name="name" value="{{$site->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Kode</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror" placeholder="Masukkan code" name="code" value="{{$site->code ?? old('code')}}">
            @error('code') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Alamat Site</label>
            <textarea class="form-control @error('address') is-invalid @enderror" placeholder="Masukan alamat" name="address">{{$site->address ?? old('address')}}</textarea>
            @error('address') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" class="form-control @error('description') is-invalid @enderror" placeholder="Masukan keterangan" name="description" value="{{$site->description ?? old('description')}}">
            @error('description') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div>
