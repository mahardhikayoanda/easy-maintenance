@extends('adminlte::page')

@section('title', 'Housekeeping Dashboard')

@section('content_header')
    @if (have_permission('dashboard_view'))
        <h1>Housekeeping Dashboard</h1>
    @endif
@stop

@section('content')
    @if (have_permission('dashboard_view'))
        <div class="row">
            <div class="col-12">

                {{-- Chart 1: Housekeeping Aktif Per Perawatan Selesai --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Housekeeping Aktif Per Perawatan Selesai</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row group-filter-container" style="gap: 1rem">
                            <div class="w-100">
                                <label>Period</label>
                                <select class="form-control form-select housekeeping-upkeep-group-filter"
                                    id="housekeeping-upkeep-filter">
                                    <option value="day">Hari</option>
                                    <option value="month" selected>Bulan</option>
                                    <option value="year">Tahun</option>
                                </select>
                            </div>
                            <div class="w-100 display-housekeeping-upkeep-date-filter display-none">
                                <label>Tanggal</label>
                                <input type="text"
                                    class="group-filter flatpickr-daterange form-control housekeeping-upkeep-group-filter"
                                    placeholder="Pilih jarak tanggal" id="housekeeping-upkeep-date-filter" value="">
                            </div>
                            <div class="w-100">
                                <label>Tahun</label>
                                <select class="form-control form-select housekeeping-upkeep-group-filter"
                                    id="housekeeping-upkeep-tahun-filter">
                                    @for ($i = 2022; $i <= now()->format('Y'); $i++)
                                        <option value="{{ $i }}"
                                            @if (now()->format('Y') == $i) selected @endif>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Site</label>
                                <select class="form-control form-select housekeeping-upkeep-group-filter site-select"
                                    id="housekeeping-upkeep-site-filter">
                                    {!! each_option($site_filter, 'name', null) !!}
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Area Location</label>
                                <select
                                    class="form-control form-select housekeeping-upkeep-group-filter area-location-select"
                                    id="housekeeping-upkeep-area-location-filter">
                                    <option value="">--Choose--</option>
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Area</label>
                                <select class="form-control form-select housekeeping-upkeep-group-filter area-select"
                                    id="housekeeping-upkeep-area-filter">
                                    <option value="">--Choose--</option>
                                </select>
                            </div>
                        </div>
                        <div id="chart1"></div>
                    </div>
                </div>

                {{-- Chart 3: Total Komplain --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Total Komplain</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row group-filter-container" style="gap: 1rem">
                            <div class="w-100">
                                <label>Period</label>
                                <select class="form-control form-select total-complaint-group-filter"
                                    id="total-complaint-filter">
                                    <option value="day">Hari</option>
                                    <option value="month" selected>Bulan</option>
                                    <option value="year">Tahun</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-2 display-total-complaint-date-filter display-none">
                                <label>Tanggal</label>
                                <input type="text"
                                    class="group-filter flatpickr-daterange form-control total-complaint-group-filter"
                                    placeholder="Pilih jarak tanggal" id="total-complaint-date-filter" value="">
                            </div>
                            <div class="w-100">
                                <label>Tahun</label>
                                <select class="form-control form-select total-complaint-group-filter"
                                    id="total-complaint-tahun-filter">
                                    @for ($i = 2022; $i <= now()->format('Y'); $i++)
                                        <option value="{{ $i }}"
                                            @if (now()->format('Y') == $i) selected @endif>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Site</label>
                                <select class="form-control form-select total-complaint-group-filter site-select"
                                    id="total-complaint-site-filter">
                                    {!! each_option($site_filter, 'name', null) !!}
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Area Location</label>
                                <select class="form-control form-select total-complaint-group-filter area-location-select"
                                    id="total-complaint-area-location-filter">
                                    <option value="">-- Choose Data --</option>
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Area</label>
                                <select class="form-control form-select total-complaint-group-filter area-select"
                                    id="total-complaint-area-filter">
                                    <option value="">-- Choose Data --</option>
                                </select>
                            </div>
                        </div>
                        <div id="chart2"></div>
                    </div>
                </div>

                {{-- Chart 4: Total Check Up --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Total Check Up</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row group-filter-container" style="gap: 1rem">
                            <div class="w-100">
                                <label>Period</label>
                                <select class="form-control form-select total-checkup-group-filter"
                                    id="total-checkup-filter">
                                    <option value="day">Hari</option>
                                    <option value="month" selected>Bulan</option>
                                    <option value="year">Tahun</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-2 display-total-checkup-date-filter display-none">
                                <label>Tanggal</label>
                                <input type="text"
                                    class="group-filter flatpickr-daterange form-control total-checkup-group-filter"
                                    placeholder="Pilih jarak tanggal" id="total-checkup-date-filter" value="">
                            </div>
                            <div class="w-100">
                                <label>Tahun</label>
                                <select class="form-control form-select total-checkup-group-filter"
                                    id="total-checkup-tahun-filter">
                                    @for ($i = 2022; $i <= now()->format('Y'); $i++)
                                        <option value="{{ $i }}"
                                            @if (now()->format('Y') == $i) selected @endif>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Site</label>
                                <select class="form-control form-select total-checkup-group-filter site-select"
                                    id="total-checkup-site-filter">
                                    {!! each_option($site_filter, 'name', null) !!}
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Area Location</label>
                                <select class="form-control form-select total-checkup-group-filter area-location-select"
                                    id="total-checkup-area-location-filter">
                                    <option value="">-- Choose Data --</option>
                                </select>
                            </div>
                            <div class="w-100">
                                <label>Area</label>
                                <select class="form-control form-select total-checkup-group-filter area-select"
                                    id="total-checkup-area-filter">
                                    <option value="">-- Choose Data --</option>
                                </select>
                            </div>
                        </div>
                        <div id="chart3"></div>
                    </div>
                </div>

                @include('housekeeping.dashboard.table')
                @include('housekeeping.dashboard.image_size_table')
            </div>
        </div>
    @endif
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/housekeeping/dashboard/page-housekeeping-dashboard.js?v=2') }}"></script>
@stop
