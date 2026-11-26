<div class="row">
    {{-- <div class="col-12 col-md-3">
        <label>Filter Type</label>
        <select class="form-control form-select group-filter"
            id="filter-type">
            <option value=day>Hari</option>
            <option value=month>Bulan</option>
            <option value=year>Tahun</option>
        </select>
    </div>
    <div class="col-12 col-md-3" id="form-date-filter">
        <div class="form-group">
            <label>Tanggal</label>
            <input type="text"
                class="group-filter flatpickr-daterange form-control group-filter"
                placeholder="Pilih jarak tanggal" id="incident-report-date-filter" value="{{ Carbon\Carbon::now()->timestamp }}">
        </div>
    </div>
    <div class="col-12 col-md-3 display-none" id="form-month-filter" >
        <label>Bulan</label>
        <select class="form-control form-select group-filter" style="width: 100%"
            id="month-filter">
            @foreach ($months as $index => $month)
                <option value="{{ $index }}" @if ($index == (int) now()->format('m')) selected @endif>{{ $month }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-3 display-none" id="form-year-filter" >
        <label>Tahun</label>
        <select class="form-control form-select group-filter" style="width: 100%"
            id="year-filter">
            @for($i=2022;$i<=now()->format('Y');$i++)
                <option value={{ $i }} @if (now()->format('Y')==$i) selected @endif>{{ $i }}</option>
                @endfor
        </select>
    </div> --}}
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Date</label>
            <input type="text" class="group-filter flatpickr-daterange form-control" placeholder="Pilih jarak tanggal" id="incident-report-date-filter" value="{{ Carbon\Carbon::now()->timestamp }}">
        </div>
    </div>
    <div class="col-12 col-md-3">
        <label>Site</label>
        <select id="site-filter" class="form-control group-filter">
            <option value="">--All--</option>
            @foreach ($site_filters as $site_filter)
            <option value="{{ $site_filter->uuid }}">{{ $site_filter->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-3">
        <label>Area Location</label>
        <select id="area-location-filter" class="form-control group-filter">
            <option value="">--All--</option>
        </select>
    </div>
    <div class="col-12 col-md-3">
        <label>Area</label>
        <select id="area-filter" class="form-control group-filter">
            <option value="">--All--</option>
        </select>
    </div>
</div>
