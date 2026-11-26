<div class="row">
    <div class="col-12 col-md-3">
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
                placeholder="Pilih jarak tanggal" id="reminder-date-filter" value="{{ Carbon\Carbon::now()->timestamp }}">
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
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Site</label>
            <select type="text" class="group-filter form-control" id="site-filter" >
                @if (isset($site_filter)) {!! each_option($site_filter, 'name', null) !!} @endif
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Asset</label>
            <select type="text" class="group-filter form-control" id="site-asset-filter" >
            </select>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Reminder Type</label>
            <select type="text" class="group-filter form-control" id="reminder-type-filter" >
                @if (isset($reminder_type_filter)) {!! each_option($reminder_type_filter, 'name', null) !!} @endif
            </select>
        </div>
    </div>
</div>

<hr>
