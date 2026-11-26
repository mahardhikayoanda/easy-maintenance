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
                placeholder="Pilih jarak tanggal" id="complaint-date-filter"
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
            <select type="text" class="form-control group-filter" id="status-filter">
                <option value="">-- All --</option>
                @if (isset($complaint_status_filter))
                    @foreach ($complaint_status_filter as $index => $row)
                        <option value="{{ $index+1 }}">{{ $row }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <div class="col-12 col-md-3">
        <div class="form-group">
            <label>Source</label>
            <select type="text" class="form-control group-filter" id="source-filter">
                <option value="">-- All --</option>
                @if (isset($complaint_source_filter))
                    @foreach ($complaint_source_filter as $index => $row)
                        <option value="{{ $index }}">{{ $row }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>
</div>

<hr>
