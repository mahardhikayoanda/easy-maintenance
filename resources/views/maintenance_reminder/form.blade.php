<div class="row p-2">
    <div class="col-12">

        <div class="row">
            <div class="col-12 col-md-6">
                <div class="form-group">
                    <label>Site</label>
                    <select type="text" class="form-control @error('site_uuid') is-invalid @enderror" id="site-uuid" name="site_uuid">
                        @if (isset($site)) {!! each_option($site, 'name', ($maintenance_reminder->site->uuid ?? old('site_uuid'))) !!} @endif
                    </select>
                    @error('reminder_type_uuid') <span class="text-danger">{{$message}}</span> @enderror
                </div>
            </div>
            <div class="col-12 col-md-6">
                <input type="hidden" id="old-site-asset-uuid" value="{{ old('site_asset_uuid') }}">
                <div class="form-group">
                    <label>Asset</label>
                    <select type="text" class="form-control @error('site_asset_uuid') is-invalid @enderror" id="site-asset-uuid" name="site_asset_uuid">
                        @if (isset($site_asset)) {!! each_option($site_asset, 'name', ($maintenance_reminder->siteAsset->uuid ?? old('site_asset_uuid'))) !!} @endif
                    </select>
                    @error('site_asset_uuid') <span class="text-danger">{{$message}}</span> @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-6">
                <div class="form-group">
                    <label>Pengulangan</label>
                    <select type="text" class="form-control @error('reminder_type_uuid') is-invalid @enderror" id="reminder-type-uuid" name="reminder_type_uuid">
                        @if (isset($reminder_type)) {!! each_option($reminder_type, 'name', ($maintenance_reminder->reminderType->uuid ?? old('reminder_type_uuid'))) !!} @endif
                    </select>
                    @error('reminder_type_uuid') <span class="text-danger">{{$message}}</span> @enderror
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="form-group">
                    <label>Tanggal Reminder</label>
                    <input type="text" class="flatpickr-date form-control @error('reminder_date') is-invalid @enderror" placeholder="Masukkan tanggal" name="reminder_date" value="{{$maintenance_reminder->reminder_date ?? old('reminder_date')}}">
                    @error('reminder_date') <span class="text-danger">{{$message}}</span> @enderror
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Judul Reminder</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" placeholder="Masukan judul reminder" name="title" value="{{$maintenance_reminder->title ?? old('title')}}">
            @error('title') <span class="text-danger">{{$message}}</span> @enderror
        </div>

        <div class="form-group">
            <label>Catatan Reminder</label>
            <textarea rows=10 class="form-control @error('text') is-invalid @enderror" placeholder="Masukan catatan reminder" name="text">{{$maintenance_reminder->text ?? old('text')}}</textarea>
            @error('text') <span class="text-danger">{{$message}}</span> @enderror
        </div>

    </div>
</div>
