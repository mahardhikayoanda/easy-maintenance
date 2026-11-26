<div class="row p-2">
    <div class="col-12">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control @error('visitor_card_site_uuid') is-invalid @enderror"
                id="visitor-card-site-uuid" name="visitor_card_site_uuid">
                <option value="">--Choose--</option>
                @if (isset($site)) {!! each_option($site, 'name',
                ($visitor_card->site->uuid ?? old('visitor_card_site_uuid')),false) !!} @endif
            </select>
            @error('visitor_card_site_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label>Type</label>
            <select type="text" class="form-control @error('visitor_card_type') is-invalid @enderror"
                id="visitor-card-type" name="visitor_card_type">
                <option value="">--Choose--</option>
                @if (isset($card_types)) 
                    @foreach ($card_types as $card_type)
                        <option value="{{ $card_type }}">{{ ucfirst($card_type) }}</option>
                    @endforeach
                @endif
            </select>
            @error('visitor_card_type') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>

    <div class="col-6">
        <div class="form-group">
            <label>Card Number Start</label>
            <input type="number" class="form-control @error('visitor_card_card_number_start') is-invalid @enderror"
                placeholder="Card Number" name="visitor_card_card_number_start" value="{{ $visitor_card->name ?? old('name') }}">
            @error('visitor_card_card_number_start')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-6">
        <div class="form-group">
            <label>Card Number End</label>
            <input type="number" class="form-control @error('visitor_card_card_number_end') is-invalid @enderror"
                placeholder="Card Number" name="visitor_card_card_number_end" value="{{ $visitor_card->name ?? old('name') }}">
            @error('visitor_card_card_number_end')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
