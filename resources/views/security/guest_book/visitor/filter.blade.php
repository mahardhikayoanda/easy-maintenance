<div class="row">
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Date</label>
            <input type="text" class="group-filter flatpickr-daterange-datetime form-control" placeholder="Pilih jarak tanggal" id="visitor-date-filter" value="{{ Carbon\Carbon::now()->format('Y-m-d') }}">
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="form-control group-filter" id="site-filter">
                @if (isset($site_filter))
                    {!! each_option($site_filter, 'name', null) !!}
                @endif
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Status</label>
            <select type="text" class="form-control group-filter" id="visitor-status-filter">
                <option value="">-- Semua Data --</option>
                @foreach ($visitor_status as $status)
                    <option value="{{ $status }}">{{ ucwords(str_replace("_", " ", $status)) }}</option>
                @endforeach

            </select>
        </div>
    </div>
</div>
