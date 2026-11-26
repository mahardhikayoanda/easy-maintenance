@extends('adminlte::page')

@section('title', 'Laporan Kejadian Detail')

@section('content_header')
@stop

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class='card-header'>
                @if ($breadcrumb) {!! $breadcrumb !!} @endif
                @if (have_permission('housekeeping_incident_report_view'))
                    <a href="/housekeeping/incident-report/{{ $hsk_incident_report->uuid }}/download-pdf" class="btn btn-danger btn-md float-right mx-1 text-light"><i class="fas fa-file-pdf"></i></a>
                @endif
                <input type="hidden" value="{{ $hsk_incident_report->uuid }}" id="hsk_incident_report_uuid">
            </div>
            <br>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <h5>Informasi Kejadian</h5>
                        <div class="card-body">
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Kejadian</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->incident }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Lokasi</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->area->areaLocation->site->name }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Area Location, Area</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->area->areaLocation->name . ', ' . $hsk_incident_report->area->name }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Hari</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ Carbon\Carbon::parse((int)
                                        $hsk_incident_report->datetime)->addHours(7)->format('l') }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Tanggal</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ Carbon\Carbon::parse((int)
                                        $hsk_incident_report->datetime)->addHours(7)->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Waktu</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ Carbon\Carbon::parse((int)
                                        $hsk_incident_report->datetime)->addHours(7)->format('H:i:s') }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Housekeeper</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->housekeeper->name }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <p class="mb-0">Manager</p>
                                </div>
                                <div class="col-sm-9">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->manager ? $hsk_incident_report->manager->name : '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <h5>Laporan</h5>
                        <div class="card-body">
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Disebabkan Oleh</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->caused }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Yang Mengakibatkan</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->source_of_problem }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Tindakan Lanjutan Hingga Selesai</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->follow_up }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Keterangan Tambahan</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{ $hsk_incident_report->remark }}</p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0">Approved At</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-0">{{ ($hsk_incident_report->approved_at) ? Carbon\Carbon::parse($hsk_incident_report->approved_at)->format('l ,d F Y H:i:s') : '-' }}</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <label>Gambar Laporan Kejadian</label>
                <div class="row">
                    @foreach ($hsk_incident_report->incidentReportImage as $image)
                    <div class="col-12 col-md-3">
                        <a href="{{ $image->photo->url }}"><img src='{{ $image->photo->url }}' width='100%' /></a>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer">
               <a href="{{route('housekeeping.incident.index')}}" class="btn btn-default float-right">
                   Kembali
               </a>
           </div>
        </div>
    </div>
</div>
@stop

@section('css')
@stop

@section('js')
@stop
