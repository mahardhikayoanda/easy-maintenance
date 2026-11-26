<div class="row">
    <div class="col-12">
        <div class="form-group">
            <label for="patrol_type">Tipe Patroli <span class="text-danger">*</span></label>
            <select name="patrol_type_id" id="patrol_type_id" class="form-control" @disabled(isset($patrol_schedule))>
                <option value="1" @selected(isset($patrol_schedule) && $patrol_schedule->patrol_type_id == 1)>Schedule</option>
                <option value="2" @selected(isset($patrol_schedule) && $patrol_schedule->patrol_type_id == 2)>Complaint</option>
            </select>
        </div>
    </div>
</div>

<div class="row" id="patrol-schedule-form-container" @if (isset($patrol_schedule) && $patrol_schedule->patrol_type_id == 2) style="display: none;" @endif>
    @if (!isset($patrol_schedule))
        <div class="col-12">
            <div class="form-group">
                <label for="title">Judul Siklus Patroli <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title"
                    value="{{ $patrol_schedule->title ?? old('title') }}">
            </div>
        </div>
    @endif
    <div class="col-12">
        <div class="form-group">
            <label for="site_uuid">Site <span class="text-danger">*</span></label>
            <select name="site_uuid" id="site_uuid" class="form-control" @disabled(isset($patrol_schedule))>
                <option value="">-- Pilih Site --</option>
                @foreach ($sites as $site)
                    <option value="{{ $site->uuid }}" @selected(isset($patrol_schedule) && $site->uuid == $patrol_schedule->site->uuid)>{{ $site->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @if (auth()->user()->userRole->role_id == 1)
        <div class="col-12">
            <div class="form-group">
                <label for="site_manager_uuid">Site Manager <span class="text-danger">*</span></label>
                <select name="manager_uuid" id="site_manager_uuid" class="form-control" @disabled(isset($patrol_schedule))>
                    <option value="">-- Pilih Site Manager --</option>
                    @isset($site_managers)
                        @foreach ($site_managers as $site_manager)
                            <option value="{{ $site_manager->uuid }}" @selected(isset($patrol_schedule) && $site_manager->uuid == $patrol_schedule->manager->uuid)>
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

    @include('security.patrol.patrol_schedule.forms.patrol_area_locations_form')
    @include('security.patrol.patrol_schedule.forms.patrol_recurring_form')
</div>

<div class="row" id="patrol-complaint-form-container"
    @if (!isset($patrol_schedule) || $patrol_schedule->patrol_type_id == 1) style="display: none;" @endif>
    <div class="col-12">
        <div class="form-group">
            <label for="site_complaint_uuid">Site <span class="text-danger">*</span></label>
            <select name="site_complaint_uuid" id="site_complaint_uuid" class="form-control"
                @disabled(isset($patrol_schedule)) style="width: 100%;">
                <option value="">-- Pilih Site --</option>
                @foreach ($sites as $site)
                    <option value="{{ $site->uuid }}" @selected(isset($patrol_schedule) && $site->uuid == $patrol_schedule->site->uuid)>{{ $site->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @if (auth()->user()->userRole->role_id == 1 && !isset($patrol_schedule))
        <div class="col-12">
            <div class="form-group">
                <label for="site_manager_complaint_uuid">Site Manager <span class="text-danger">*</span></label>
                <select name="manager_complaint_uuid" id="site_manager_complaint_uuid" class="form-control"
                    style="width: 100%;" @disabled(isset($patrol_schedule))>
                    <option value="">-- Pilih Site Manager --</option>
                    @isset($site_managers)
                        @foreach ($site_managers as $site_manager)
                            <option value="{{ $site_manager->manager->uuid }}" @selected(isset($patrol_schedule) && $site_manager->manager->uuid == $patrol_schedule->manager->uuid)>
                                {{ $site_manager->manager->name }}
                            </option>
                        @endforeach
                    @endisset
                </select>
            </div>
        </div>
    @endif

    @include('security.patrol.patrol_schedule.forms.patrol_complaint_form')
</div>

<input type="hidden" name="version" value="{{ $patrol_schedule->version ?? 1 }}">

@push('js')
    <script>
        const PATROL_RECURRENCE_TYPE = @json($patrol_recurence_type);
        const INITIAL_PATROL_SCHEDULE = @json($patrol_schedule ?? null);

        const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const DAYS_ENG = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const IS_MASTER_ADMIN = @json(auth()->user()->userRole->role_id == 1);
    </script>

    <script src="{{ asset('js/page/security/patrol/patrol-schedule/page-patrol-schedule-form.js?v=1') }}"></script>
    <script src="{{ asset('js/page/security/patrol/patrol-schedule/page-patrol-recurring.js?v=1') }}"></script>
    <script src="{{ asset('js/page/security/patrol/patrol-schedule/page-patrol-area-locations.js?v=1') }}"></script>
    <script src="{{ asset('js/page/security/patrol/patrol-schedule/page-patrol-complaint-form.js?v=1') }}"></script>
@endpush
