{{-- <div class="row">
    <div class="col-12">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control @error('site_uuid') is-invalid @enderror" id="site-uuid" name="site_uuid">
            @if (isset($sites)) {!! each_option($sites, 'name', ($check_up_item->checkUpItemAreas->first()->area->areaLocation->site->uuid ?? old('site_uuid'))) !!} @endif
            </select>
            @error('site_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div> --}}

@php
    $selected_area_uuids = [];

    if (isset($check_up_item) && $check_up_item->exists && $check_up_item->checkUpItemAreas) {
        $selected_area_uuids = $check_up_item->checkUpItemAreas->pluck('area.uuid')->toArray();
    }
@endphp
<div class="row">
    <div class="col-12">
        <div class="form-group">
            <label>Area</label>
            <select type="text" class="form-control @error('area_uuid') is-invalid @enderror" id="area-uuid" multiple="multiple" name="area_uuid[]">
                @foreach ($areas as $row)
                    <option 
                        value="{{ $row->uuid }}"
                        @if(in_array($row->uuid, $selected_area_uuids)) selected @endif
                    >
                        {{ $row->name }}
                    </option>
                @endforeach
            </select>
            @error('area_uuid') <span class="text-danger">{{$message}}</span> @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="form-group">
            <label for="site_uuid">Title <span style="color: red">*</span></label>
            <input type="text" class="form-control" id="title" name="title" required
                value="{{ old('title') ?? (isset($check_up_item) ? $check_up_item->title : '') }}"
                placeholder="Masukan title...">
            @error('title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-6">
        <div class="form-group">
            <label for="checker_name">Kode <span style="color: red">*</span></label>
            <input type="text" class="form-control" id="code" name="code" required
                value="{{ old('code') ?? (isset($check_up_item) ? $check_up_item->code : '') }}"
                placeholder="Masukan kode...">
            @error('code')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="form-group">
            <label for="status">Status <span style="color: red">*</span></label>
            <select class="form-control" id="status" name="status" required value="{{ old('status') }}">
                @foreach (App\Enums\MasterData\CheckUpItemStatus::cases() as $status)
                    <option value="{{ $status->value }}"
                        {{ old('status') == $status->value ? 'selected' : (isset($check_up_item) ? ($check_up_item->status == $status->value ? 'selected' : '') : '') }}>
                        {{ $status->label() }}</option>
                @endforeach
            </select>
            @error('status')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="form-group">
            <label for="description">Keterangan</label>
            <textarea class="form-control" id="description" name="description" rows="3" required
                value="{{ old('description') ?? (isset($check_up_item) ? $check_up_item->description : '') }}"
                placeholder="Masukan keterangan..."></textarea>
            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>


<div class="row">
    <div class="col-12">
        <label for="conditions">Kondisi <span style="color: red">*</span></label>
    </div>
    @if (isset($check_up_item))
        @foreach ($check_up_item->checkUpItemConditions as $index => $condition)
            <div class="col-6">
                <input type="text" class="form-control" name="check_up_item_conditions[{{ $index }}]"
                    readonly placeholder="Masukan kondisi..." value="{{ $condition->condition }}" readonly>
            </div>
        @endforeach
    @else
        <div class="col-6">
            <input type="text" class="form-control" name="check_up_item_conditions[0][condition]"
                placeholder="Masukan kondisi..." value="Ya" readonly>
        </div>
        <div class="col-6">
            <input type="text" class="form-control" name="check_up_item_conditions[1][condition]"
                placeholder="Masukan kondisi..." value="Tidak" readonly>
        </div>
    @endif
</div>

@push('js')
    <script src="{{ asset('js/page/security/master-data/check-up-item/page-check-up-item-form.js?v=1') }}"></script>
@endpush
