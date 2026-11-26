{{-- {{ dd($check_up_template) }} --}}

<div class="row">
    <div class="col-12">
        <div class="form-group">
            <label for="name">Nama Template <span style="color: red">*</span></label>
            <input type="text" class="form-control" id="name" name="name"
                value="{{ old('name') ?? (isset($check_up_template) ? $check_up_template->name : '') }}"
                placeholder="Masukan nama template...">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-6">
        <div class="form-group">
            <label for="code">Kode <span style="color: red">*</span></label>
            <input type="text" class="form-control" id="code" name="code"
                value="{{ old('code') ?? (isset($check_up_template) ? $check_up_template->code : '') }}"
                placeholder="Masukan kode...">
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="form-group">
            <label for="status">Status <span style="color: red">*</span></label>
            <select class="form-control" id="status" name="status" value="{{ old('status') }}">
                @foreach (App\Enums\MasterData\CheckUpTemplateStatus::cases() as $status)
                    <option value="{{ $status->value }}"
                        {{ old('status') == $status->value ? 'selected' : (isset($check_up_template) ? ($check_up_template->status == $status->value ? 'selected' : '') : '') }}>
                        {{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="form-group">
            <label for="description">Keterangan</label>
            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Masukan keterangan...">{{ old('description') ?? (isset($check_up_template) ? $check_up_template->description : '') }}</textarea>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-4">
        <div class="form-group">
            <label for="site_uuid">Site <span style="color: red">*</span></label>
            <select class="form-control select2" id="site_uuid" name="site_uuid"
                @if (isset($check_up_template)) disabled @endif>
                <option value="">-- Pilih Site --</option>
                @foreach ($sites ?? [] as $site)
                    <option value="{{ $site->uuid }}"
                        {{ isset($check_up_template) && $check_up_template->site->uuid == $site->uuid ? 'selected' : '' }}>
                        {{ $site->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="form-group">
            <label for="area_location_uuid">Area Location (lantai) <span style="color: red">*</span></label>
            <select class="form-control select2" id="area_location_uuid" name="area_location_uuid"
                @if (isset($check_up_template)) disabled @endif>
                <option value="">-- Pilih Area Location --</option>
                @foreach ($area_locations ?? [] as $area_location)
                    <option value="{{ $area_location->uuid }}"
                        {{ isset($check_up_template) && $check_up_template->areaLocation->uuid == $area_location->uuid ? 'selected' : '' }}>
                        {{ $area_location->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="form-group">
            <label for="area_uuid">Area <span style="color: red">*</span></label>
            <select class="form-control select2" id="area_uuid" name="area_uuid"
                @if (isset($check_up_template)) disabled @endif>
                <option value="">-- Pilih Area --</option>
                @foreach ($areas ?? [] as $area)
                    <option value="{{ $area->uuid }}"
                        {{ isset($check_up_template) && $check_up_template->area->uuid == $area->uuid ? 'selected' : '' }}>
                        {{ $area->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<hr />

@include('security.master_data.check_up_template.forms.check_up_items_template_form')

@push('js')
    <script src="{{ asset('js/page/security/master-data/check-up-template/page-check-up-template-form.js?v=1') }}">
    </script>
@endpush
