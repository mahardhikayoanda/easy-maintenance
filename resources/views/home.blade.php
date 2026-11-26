@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
@if(have_permission('dashboard_view'))
<h1>Dashboard</h1>
@endif
@stop

@section('content')
{{-- --}}
@if(have_permission('user_create'))
{{-- <p><img width="500px"
        src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->merge('img/maxima-logo.png', .3, true)->size(500)->generate('https://selo.wablas.com/whatsapp/device/kq1cSK7duMQPz9UH4rmhkaDDug2H7wtZU6fpzfH7UHw0ZCu2ItY6f0vYeqNkBr2YlaAZ4VnzEFv8kvltxboDowqpJeybv1gYD6C38r4EWPoYwpISMyoRMeradjQa8YFdjXASKblUwng4QEOE0l810rsiyPnT5M7FzNkwB724WRQ9aYOMuzXRDaVFFfNHAatJOec5oRy8CjZehrL5IHtPLLEgl62wwrtSl3NjIrD8curva818Ss8uUpXRGSXNB0I')) !!} ">;
</p> --}}
@endif

@if(have_permission('dashboard_view'))
<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="row">
                <div class="col-12 col-md-3">
                    <label>Teknisi/Maintenance Selesai</label>
                    <select class="form-control form-select teknisi-maintenance-selesai-group-filter"
                        id="teknisi-maintenance-selesai-filter">
                        <option value=day>Hari</option>
                        <option value=month>Bulan</option>
                        <option value=year>Tahun</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 display-teknisi-maintenance-selesai-date-filter display-none">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="text"
                            class="group-filter flatpickr-daterange form-control teknisi-maintenance-selesai-group-filter"
                            placeholder="Pilih jarak tanggal" id="teknisi-maintenance-selesai-date-filter" value="">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <label>Tahun</label>
                    <select class="form-control form-select teknisi-maintenance-selesai-group-filter"
                        id="teknisi-maintenance-selesai-tahun-filter">
                        @for($i=2022;$i<=now()->format('Y');$i++)
                            <option value={{ $i }} @if (now()->format('Y')==$i) selected @endif>{{ $i }}</option>
                            @endfor
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label>Site</label>
                    <select class="form-control form-select teknisi-maintenance-selesai-group-filter"
                        id="teknisi-maintenance-selesai-site-filter">
                        {!! each_option($site_filter, 'name', null) !!}
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label>Asset Category</label>
                    <select class="form-control form-select teknisi-maintenance-selesai-group-filter"
                        id="teknisi-maintenance-selesai-asset-category-filter">
                        {!! each_option($asset_category, 'name', null) !!}
                    </select>
                </div>
            </div>
            <div id="chart1"></div>
        </div>

        <div class="card">
            <div class="row">
                <div class="col-12 col-md-3">
                    <label>Total Jadwal Kerja</label>
                    <select class="form-control form-select total-jadwal-kerja-group-filter"
                        id="total-jadwal-kerja-filter">
                        <option value=day>Hari</option>
                        <option value=month>Bulan</option>
                        <option value=year>Tahun</option>
                    </select>
                </div>

                <div class="col-12 col-md-3 display-total-jadwal-kerja-date-filter display-none">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="text"
                            class="group-filter flatpickr-daterange form-control total-jadwal-kerja-group-filter"
                            placeholder="Pilih jarak tanggal" id="total-jadwal-kerja-date-filter" value="">
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label>Tahun</label>
                    <select class="form-control form-select total-jadwal-kerja-group-filter"
                        id="total-jadwal-kerja-tahun-filter">
                        @for($i=2022;$i<=now()->format('Y');$i++)
                            <option value={{ $i }} @if (now()->format('Y')==$i) selected @endif>{{ $i }}</option>
                            @endfor
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label>Site</label>
                    <select class="form-control form-select total-jadwal-kerja-group-filter"
                        id="total-jadwal-kerja-site-filter">
                        {!! each_option($site_filter, 'name', null) !!}
                    </select>
                </div>
            </div>
            <div id="chart2"></div>
        </div>

        <div class="card">
            <div class="row">
                <div class="col-12 col-md-3">
                    <label>Total Komplain</label>
                    <select class="form-control form-select total-komplain-group-filter" id="total-komplain-filter">
                        <option value=day>Hari</option>
                        <option value=month>Bulan</option>
                        <option value=year>Tahun</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 display-total-komplain-date-filter display-none">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="text"
                            class="group-filter flatpickr-daterange form-control total-komplain-group-filter"
                            placeholder="Pilih jarak tanggal" id="total-komplain-date-filter" value="">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <label>Tahun</label>
                    <select class="form-control form-select total-komplain-group-filter"
                        id="total-komplain-tahun-filter">
                        @for($i=2022;$i<=now()->format('Y');$i++)
                            <option value={{ $i }} @if (now()->format('Y')==$i) selected @endif>{{ $i }}</option>
                            @endfor
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label>Site</label>
                    <select class="form-control form-select total-komplain-group-filter"
                        id="total-komplain-site-filter">
                        {!! each_option($site_filter, 'name', null) !!}
                    </select>
                </div>
            </div>
            <div id="chart3"></div>
        </div>

        <div class="row">
            <div class="col-12 col-xl-6">
                <div class="card">
                    <div class="row">
                        <div class="col-6">
                            <label>Jumlah Merk</label>
                        </div>
                        <div class="col-6">
                            <a href="/asset-brand" class="btn btn-info text-light float-right">Go to page</a>
                        </div>
                    </div>
                    <br>
                    <select class="form-control form-select" id="jumlah-merk-site-filter">
                        {!! each_option($site_filter, 'name', null) !!}
                    </select>
                    <br>
                    <table id="jumlah_merk" class="table table-md table-hover dt-responsive nowrap" width="100%">
                        <thead>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-12 col-xl-6">
                <div class="card">
                    <div class="row">
                        <div class="col-6">
                            <label>Jumlah Aset</label>
                        </div>
                        <div class="col-6">
                            <a href="/asset" class="btn btn-info text-light float-right">Go to page</a>
                        </div>
                    </div>
                    <br>
                    <select class="form-control form-select" id="jumlah-aset-site-filter">
                        {!! each_option($site_filter, 'name', null) !!}
                    </select>
                    <br>
                    <table id="jumlah_aset" class="table table-md table-hover dt-responsive nowrap" width="100%">
                        <thead>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 p-0">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Site Image Sizes</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped" id="site-image-size-table">
                        <thead></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


</div>
@endif
@stop

@section('css')
@stop

@section('js')
<script src="{{ asset('js/page/page-dashboard.js?v=3') }}"></script>
<script>
    const x = document.getElementById("demo");

    function getLocation() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition);
      } else {
        x.innerHTML = "Geolocation is not supported by this browser.";
      }
    }

    function showPosition(position) {
      x.innerHTML = "Latitude: " + position.coords.latitude +
      "<br>Longitude: " + position.coords.longitude;
    }

    function siteImageSizes() {
        const table = $('#site-image-size-table');

        datatableHandleFetchData({
            html: table,
            serverSide: false,
            url: '/dashboard/total-engineering-image-size',
            column: [
                { title: "Site Name", data: 'name' },
                { title: "Maintenance Report Image Size", data: 'maintenance_report_image' },
                { title: "Maintenance Complaint Image Size", data: 'maintenance_complaint_image' },
                { title: "Engineering Complaint Image Size", data: 'engineering_complaint_image' },
                { title: "Engineering Incident Image Size", data: 'engineering_incident_image' },
            ]
        }, false)
    }

    siteImageSizes();
</script>
@stop
