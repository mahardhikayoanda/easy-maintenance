<div class="row">
    <div class="col-12 col-md-3">
        <label>Filter Type</label>
        <select class="form-control form-select group-filter" id="filter-type">
            <option value=day>Hari</option>
            <option value=month>Bulan</option>
            <option value=year>Tahun</option>
        </select>
    </div>
    <div class="col-12 col-md-3" id="form-date-filter">
        <div class="form-group">
            <label>Tanggal</label>
            <input type="text" class="group-filter flatpickr-daterange form-control group-filter"
                placeholder="Pilih jarak tanggal" id="attendance-date-filter"
                value="{{ Carbon\Carbon::now()->timestamp }}">
        </div>
    </div>
    <div class="col-12 col-md-3 display-none" id="form-month-filter">
        <label>Bulan</label>
        <select class="form-control form-select group-filter" style="width: 100%" id="month-filter">
            @foreach ($months as $index => $month)
                <option value="{{ $index }}" @if ($index == (int) now()->format('m')) selected @endif>
                    {{ $month }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-3 display-none" id="form-year-filter">
        <label>Tahun</label>
        <select class="form-control form-select group-filter" style="width: 100%" id="year-filter">
            @for ($i = 2022; $i <= now()->format('Y'); $i++)
                <option value={{ $i }} @if (now()->format('Y') == $i) selected @endif>{{ $i }}
                </option>
            @endfor
        </select>
    </div>
    <div class="col-12 col-md-3">
        <label>Site</label>
        <select class="form-control form-select group-filter" style="width: 100%" id="site-filter">
            <option value="">--All--</option>
            @foreach ($site_filters as $site_filter)
                <option value="{{ $site_filter->uuid }}">{{ $site_filter->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Housekeeping</label>
            <select type="text" class="form-control group-filter" id="housekeeping-filter">
                @if (isset($housekeeping_filter))
                    {!! each_option($housekeeping_filter, 'name', null) !!}
                @endif
            </select>
        </div>
    </div>
</div>
