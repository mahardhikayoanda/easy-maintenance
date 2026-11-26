<div class="row p-2">
    <div class="col-12">
        <div class="form-group">
            <h3>{{ $app_config->name }}</h3>
        </div>

        <div class="form-group">
            <label>Value</label>

            @if ($app_config->editor_type == 1)
            <input type="text" class="form-control @error('value') is-invalid @enderror" placeholder="Masukan Nilai" name="value" value="{{$app_config->value ?? old('value')}}">
            @error('value') <span class="text-danger">{{$message}}</span> @enderror
            @else
            <textarea rows=15 class="form-control @error('value') is-invalid @enderror" placeholder="Masukan Nilai" name="value" > {{$app_config->value ?? old('value')}} </textarea>
            @error('value') <span class="text-danger">{{$message}}</span> @enderror
            @endif
        </div>
    </div>
</div>
