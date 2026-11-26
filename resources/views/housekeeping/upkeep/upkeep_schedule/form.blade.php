<div class="row">
    <div class="col-12">
        <div class="form-group">
            <label for="upkeep_type">Tipe Upkeep <span class="text-danger">*</span></label>
            <select name="upkeep_type_id" id="upkeep_type_id" class="form-control" @disabled(isset($upkeep_schedule))>
                <option value="1" @selected(isset($upkeep_schedule) && $upkeep_schedule->upkeep_type_id == 1)>Schedule</option>
                <option value="2" @selected(isset($upkeep_schedule) && $upkeep_schedule->upkeep_type_id == 2)>Complaint</option>
            </select>
        </div>
    </div>
</div>

<div class="row" id="upkeep-schedule-form-container" @if (isset($upkeep_schedule) && $upkeep_schedule->upkeep_type_id == 2) style="display: none;" @endif>
    @if (!isset($upkeep_schedule))
        <div class="col-12">
            <div class="form-group">
                <label for="title">Judul Siklus Upkeep <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title"
                    value="{{ $upkeep_schedule->title ?? old('title') }}">
            </div>
        </div>
    @endif
    <div class="col-12">
        <div class="form-group">
            <label for="site_uuid">Site <span class="text-danger">*</span></label>
            <select name="site_uuid" id="site_uuid" class="form-control" @disabled(isset($upkeep_schedule))>
                <option value="">-- Pilih Site --</option>
                @foreach ($sites as $site)
                    <option value="{{ $site->uuid }}" @selected(isset($upkeep_schedule) && $site->uuid == $upkeep_schedule->site->uuid)>{{ $site->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @if (auth()->user()->userRole->role_id == 1)
        <div class="col-12">
            <div class="form-group">
                <label for="site_manager_uuid">Site Manager <span class="text-danger">*</span></label>
                <select name="manager_uuid" id="site_manager_uuid" class="form-control" @disabled(isset($upkeep_schedule))>
                    <option value="">-- Pilih Site Manager --</option>
                    @isset($site_managers)
                        @foreach ($site_managers as $site_manager)
                            <option value="{{ $site_manager->uuid }}" @selected(isset($upkeep_schedule) && $site_manager->uuid == $upkeep_schedule->manager->uuid)>
                                {{ $site_manager->name }}
                            </option>
                        @endforeach
                    @endisset
                </select>
            </div>
        </div>
    @endif

    <div class="col-12">
        <hr>
    </div>

    @include('housekeeping.upkeep.upkeep_schedule.forms.upkeep_area_locations_form')
    @include('housekeeping.upkeep.upkeep_schedule.forms.upkeep_recurring_form')
</div>

<div class="row" id="upkeep-complaint-form-container"
    @if (!isset($upkeep_schedule) || $upkeep_schedule->upkeep_type_id == 1) style="display: none;" @endif>
    <div class="col-12">
        <div class="form-group">
            <label for="site_complaint_uuid">Site <span class="text-danger">*</span></label>
            <select name="site_complaint_uuid" id="site_complaint_uuid" class="form-control"
                @disabled(isset($upkeep_schedule)) style="width: 100%;">
                <option value="">-- Pilih Site --</option>
                @foreach ($sites as $site)
                    <option value="{{ $site->uuid }}" @selected(isset($upkeep_schedule) && $site->uuid == $upkeep_schedule->site->uuid)>{{ $site->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @if (auth()->user()->userRole->role_id == 1 && !isset($upkeep_schedule))
        <div class="col-12">
            <div class="form-group">
                <label for="site_manager_complaint_uuid">Site Manager <span class="text-danger">*</span></label>
                <select name="manager_complaint_uuid" id="site_manager_complaint_uuid" class="form-control"
                    style="width: 100%;" @disabled(isset($upkeep_schedule))>
                    <option value="">-- Pilih Site Manager --</option>
                    @isset($site_managers)
                        @foreach ($site_managers as $site_manager)
                            <option value="{{ $site_manager->manager->uuid }}" @selected(isset($upkeep_schedule) && $site_manager->manager->uuid == $upkeep_schedule->manager->uuid)>
                                {{ $site_manager->manager->name }}
                            </option>
                        @endforeach
                    @endisset
                </select>
            </div>
        </div>
    @endif


    @include('housekeeping.upkeep.upkeep_schedule.forms.upkeep_complaint_form')
</div>

<input type="hidden" name="version" value="{{ $upkeep_schedule->version ?? 1 }}">

@push('js')
    <script>
        const UPKEEP_RECURRENCE_TYPE = @json($upkeep_recurence_type);
        const INITIAL_UPKEEP_SCHEDULE = @json($upkeep_schedule ?? null);

        const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const DAYS_ENG = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const IS_MASTER_ADMIN = @json(auth()->user()->userRole->role_id == 1);
    </script>

    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-schedule/page-upkeep-schedule-form.js?v=1') }}"></script>
    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-schedule/page-upkeep-recurring.js?v=1') }}"></script>
    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-schedule/page-upkeep-area-locations.js?v=1') }}"></script>
    <script src="{{ asset('js/page/housekeeping/upkeep/upkeep-schedule/page-upkeep-complaint-form.js?v=1') }}"></script>
@endpush
