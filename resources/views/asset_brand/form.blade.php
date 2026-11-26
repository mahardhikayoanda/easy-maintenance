<div class="row p-2">
    <div class="col-12 col-md-4 float-right">
        <label for="upload-image">Logo Merk</label>
        <input type="file" id="upload-image" name='image' class="form-control @error('image') is-invalid @enderror"/>
        @error('image')<span class="text-danger">{{$message}}</span> @enderror
        <img id="preview-image" src="{{ (isset($asset_brand) and isset($asset_brand->photo)) ? $asset_brand->photo->generateUrl()->url : asset('img/no_picture.png') }}" alt="your image" width="100%" />
    </div>

    <div class="col-12 col-md-8">
        <div class="form-group">
            <label>Nama Merk</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Masukan nama merk" name="name" value="{{$asset_brand->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Kode</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror" placeholder="Masukan Kode" name="code" value="{{$asset_brand->code ?? old('code')}}">
            @error('code') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" class="form-control @error('description') is-invalid @enderror" placeholder="Masukan keterangan" name="description" value="{{$asset_brand->description ?? old('description')}}">
            @error('description') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div>
