@extends('adminlte::page')

@section('title', 'Security Dashboard')

@section('content_header')
    @if (have_permission('dashboard_view'))
        <h1>Security Dashboard</h1>
    @endif
@stop

@section('content')
    @if (have_permission('dashboard_view'))
        <div class="row">
            <div class="col-12">

                {{-- Chart 1: Security Aktif Per Patrol Selesai --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Security Aktif Per Patrol Selesai</h3>
                    </div>
                    <div class="card-body">
                        <div class="row group-filter-container">
                            <div class="col-12 col-md-3 mb-2">
                                <label>Period</label>
                                <select class="form-control form-select security-patrol-group-filter"
                                    id="security-patrol-filter">
                                    <option value="day">Hari</option>
                                    <option value="month" selected>Bulan</option>
                                    <option value="year">Tahun</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2 display-security-patrol-date-filter display-none">
                                <label>Tanggal</label>
                                <input type="text"
                                    class="group-filter flatpickr-daterange form-control security-patrol-group-filter"
                                    placeholder="Pilih jarak tanggal" id="security-patrol-date-filter" value="">
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Tahun</label>
                                <select class="form-control form-select security-patrol-group-filter"
                                    id="security-patrol-tahun-filter">
                                    @for ($i = 2022; $i <= now()->format('Y'); $i++)
                                        <option value="{{ $i }}"
                                            @if (now()->format('Y') == $i) selected @endif>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Site</label>
                                <select class="form-control form-select security-patrol-group-filter site-select"
                                    id="security-patrol-site-filter">
                                    {!! each_option($site_filter, 'name', null) !!}
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Area Location</label>
                                <select class="form-control form-select security-patrol-group-filter area-location-select"
                                    id="security-patrol-area-location-filter">
                                    <option value="">--Choose--</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Area</label>
                                <select class="form-control form-select security-patrol-group-filter area-select"
                                    id="security-patrol-area-filter">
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
                        <div class="row group-filter-container">
                            <div class="col-12 col-md-3 mb-2">
                                <label>Period</label>
                                <select class="form-control form-select total-complaint-group-filter"
                                    id="total-complaint-filter">
                                    <option value="day">Hari</option>
                                    <option value="month" selected>Bulan</option>
                                    <option value="year">Tahun</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 display-total-complaint-date-filter display-none">
                                <label>Tanggal</label>
                                <input type="text"
                                    class="group-filter flatpickr-daterange form-control total-complaint-group-filter"
                                    placeholder="Pilih jarak tanggal" id="total-complaint-date-filter" value="">
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Tahun</label>
                                <select class="form-control form-select total-complaint-group-filter"
                                    id="total-complaint-tahun-filter">
                                    @for ($i = 2022; $i <= now()->format('Y'); $i++)
                                        <option value="{{ $i }}"
                                            @if (now()->format('Y') == $i) selected @endif>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Site</label>
                                <select class="form-control form-select total-complaint-group-filter site-select"
                                    id="total-complaint-site-filter">
                                    {!! each_option($site_filter, 'name', null) !!}
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Area Location</label>
                                <select class="form-control form-select total-complaint-group-filter area-location-select"
                                    id="total-complaint-area-location-filter">
                                    <option value="">-- Choose Data --</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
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

                {{-- Chart 4: Total Visitor --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Total Visitor</h3>
                    </div>
                    <div class="card-body">
                        <div class="row group-filter-container">
                            <div class="col-12 col-md-3 mb-2">
                                <label>Period</label>
                                <select class="form-control form-select total-visitor-group-filter"
                                    id="total-visitor-filter">
                                    <option value="day">Hari</option>
                                    <option value="month" selected>Bulan</option>
                                    <option value="year">Tahun</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 display-total-visitor-date-filter display-none">
                                <label>Tanggal</label>
                                <input type="text"
                                    class="group-filter flatpickr-daterange form-control total-visitor-group-filter"
                                    placeholder="Pilih jarak tanggal" id="total-visitor-date-filter" value="">
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Tahun</label>
                                <select class="form-control form-select total-visitor-group-filter"
                                    id="total-visitor-tahun-filter">
                                    @for ($i = 2022; $i <= now()->format('Y'); $i++)
                                        <option value="{{ $i }}"
                                            @if (now()->format('Y') == $i) selected @endif>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Site</label>
                                <select class="form-control form-select total-visitor-group-filter site-select"
                                    id="total-visitor-site-filter">
                                    {!! each_option($site_filter, 'name', null) !!}
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Area Location</label>
                                <select class="form-control form-select total-visitor-group-filter area-location-select"
                                    id="total-visitor-area-location-filter">
                                    <option value="">-- Choose Data --</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-2">
                                <label>Area</label>
                                <select class="form-control form-select total-visitor-group-filter area-select"
                                    id="total-visitor-area-filter">
                                    <option value="">-- Choose Data --</option>
                                </select>
                            </div>
                        </div>
                        <div id="chart3"></div>
                    </div>
                </div>

                @include('security.dashboard.table')
                @include('security.dashboard.image_size_table')
            </div>
        </div>
    @endif
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/security/dashboard/page-security-dashboard.js?v=2') }}"></script>
@stop
