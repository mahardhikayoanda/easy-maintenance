<div class="row p-2">
    <div class="col-12">
        <div class="form-group">
            <label>Tipe Maintenance</label>
            <select class="form-control" name="maintenance_type_id" id="maintenance-type-id"
                @if (isset($maintenance_schedule)) disabled @endif>
                <option value="1">Schedule</option>
                <option value="2" @if (isset($maintenance_schedule) and $maintenance_schedule->maintenance_type_id == 2 or old('maintenance_type_id') == 2) selected @endif>Complaint</option>
            </select>
            @if (isset($maintenance_schedule))
                <input type="hidden" name="maintenance_type_id" id="{{ $maintenance_schedule->maintenance_type_id }}">
            @endif
        </div>
    </div>

    <div class="col-12 pr-0">
        {!! (isset($maintenance_schedule) and $maintenance_schedule->is_pending) ? '<b>Maintenance Pending</b>' : '' !!}
        <hr>
    </div>

    @if (!isset($maintenance_schedule))
        <div class="col-12 pr-0" id="maintenance-title-container">
            <div class="form-group">
                <label>Title</label>
                <input type="text" class="form-control" name="title" id="title"
                    value="{{ isset($maintenance_schedule) ? $maintenance_schedule->title : old('title') }}">
            </div>

            {{-- <hr /> --}}
        </div>
    @endif

    <div class="form-group col-12 pr-0">
        <label>Site</label>
        <select type="text" class="form-control @error('site_uuid') is-invalid @enderror" id="schedule-site-uuid"
            name="site_uuid" style="width:100%" @if (isset($maintenance_schedule)) disabled @endif>
            <option value=''>--Pilih Data--</option>
            @if (isset($site))
                {!! each_option($site, 'name', $maintenance_schedule->site->uuid ?? old('site_uuid') ?? $site_uuid, false) !!}
            @endif
        </select>
        @if (isset($maintenance_schedule))
            <input type="hidden" name="site_uuid" value="{{ $maintenance_schedule->site->uuid }}">
        @endif
        @error('site_uuid')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    @include('maintenance_schedule.forms.multiple_assets_form')

    @include('maintenance_schedule.forms.complaint_schedule')

    @if (!(isset($maintenance_schedule) and $maintenance_schedule->maintenance_type_id == 1))
        <div class="col-12 form-group pr-0" id="maintenance-complaint-date-container">
            <hr />

            <label>Tanggal dan waktu</label>
            <input type="text" class="flatpickr-datetime form-control" name="datetime" id="complaint-date"
                value="{{ isset($maintenance_schedule) ? $maintenance_schedule->datetime : old('datetime') }}">
        </div>
    @endif

    @include('maintenance_schedule.forms.schedule_form')
</div>

@push('js')
    <script>
        MAINTENANCE_RECURRENCE_TYPE = {!! json_encode($maintenance_recurence_type) !!};
    </script>
@endpush
