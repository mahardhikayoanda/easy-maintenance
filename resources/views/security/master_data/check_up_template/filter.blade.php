<div class="row">
    <div class="col-12 col-lg-3">
        <div class="form-group">
            <label for="status-filter">Status</label>
            <select class="form-control group-filter" id="status-filter">
                <option value="">Semua</option>
                @foreach (App\Enums\MasterData\CheckUpTemplateStatus::cases() as $status)
                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="form-group">
            <label for="site-uuid-filter">Site</label>
            <select class="form-control group-filter" id="site-uuid-filter">
                <option value="">Semua</option>
                @foreach ($site_filter ?? [] as $site)
                    <option value="{{ $site->uuid }}">{{ $site->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="form-group">
            <label for="area-location-uuid-filter">Area Location</label>
            <select class="form-control group-filter" id="area-location-uuid-filter">
                <option value="">Semua</option>
            </select>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="form-group">
            <label for="area-uuid-filter">Area</label>
            <select class="form-control group-filter" id="area-uuid-filter">
                <option value="">Semua</option>
            </select>
        </div>
    </div>
</div>
