<div class="row p-2">
    <div class="col-12">
        <div class="form-group">
            <label>Nama Kategori Asset</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Masukan nama kategori site" name="name" value="{{$asset_category->name ?? old('name')}}">
            @error('name') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Kode</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror" placeholder="Masukan Kode" name="code" value="{{$asset_category->code ?? old('code')}}">
            @error('code') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" class="form-control @error('description') is-invalid @enderror" placeholder="Masukan keterangan" name="description" value="{{$asset_category->description ?? old('description')}}">
            @error('description') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div>

