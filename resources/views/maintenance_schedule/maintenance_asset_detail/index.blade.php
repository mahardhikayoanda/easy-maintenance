@extends('adminlte::page')

@section('title', 'Maintenance Asset Detail')

@section('content_header')
@stop

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class='card-header'>
                    <input type="hidden" id="maintenance-schedule-uuid" value="{{ $maintenance_schedule->uuid }}">

                    <button id="download-pdf" class="btn btn-danger btn-md float-right mx-1"><i
                            class="fas fa-file-pdf"></i></button>
                    <button id="download-excel" class="btn btn-success btn-md float-right mx-1"><i
                            class="fas fa-file-excel"></i></button>
                    @if ($breadcrumb)
                        {!! $breadcrumb !!}
                    @endif
                </div>
                <br>
                <div class="card-body">
                    <input type="hidden" id="maintenance-asset-uuid" value="{{ $maintenance_asset_uuid }}">
                    {{--  @include('maintenance_schedule.maintenance_asset_detail.filter')  --}}
                    <br>
                    @if ($maintenance_asset != null)
                        <table class="table no-border">
                            <tr>
                                <td><b>Maintenance No.</b><br>{{ $maintenance_schedule->maintenance_no }}</td>
                                <td><b>Site</b><br>{{ $maintenance_schedule->site->name }}</td>
                                <td><b>Address</b><br>{{ $maintenance_schedule->site->address }}</td>
                                <td><b>Date
                                        Time</b><br>{{ Carbon\Carbon::parse($maintenance_schedule->datetime)->format('d F Y H:i:s') }}
                                </td>
                            </tr>
                            <tr>
                                <td><b>Aset</b><br>{{ $maintenance_asset->siteAsset->name ?? '-' }}</td>
                                <td><b>Ruangan</b><br>{{ $maintenance_asset->asset_location ?? '-' }}</td>
                                <td><b>Merk</b><br>{{ $maintenance_asset->siteAsset->assetBrand->name ?? '-' }}</td>
                                <td><b>Type</b><br>{{ $maintenance_asset->siteAsset->asset_type ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><b>Waktu
                                        mulai</b><br>{{ Carbon\Carbon::parse($maintenance_asset->start_at)->addHours(7)->format('d F Y H:i:s') }}
                                </td>
                                <td><b>Waktu
                                        Selesai</b><br>{{ $maintenance_asset->finish_at != null ? Carbon\Carbon::parse($maintenance_asset->finish_at)->addHours(7)->format('d F Y H:i:s') : '-' }}
                                </td>

                                <?php
                                // calculate on hours and minutes
                                $start_at = Carbon\Carbon::parse($maintenance_asset->start_at)->addHours(7);
                                $finish_at = Carbon\Carbon::parse($maintenance_asset->finish_at)->addHours(7);
                                
                                $duration = $start_at->diffInHours($finish_at);
                                $duration = floor($duration);
                                
                                $duration_minutes = $start_at->diffInMinutes($finish_at);
                                $duration_minutes = floor($duration_minutes);
                                
                                if ($duration > 1) {
                                    $duration_minutes = $duration_minutes - $duration * 60;
                                }
                                
                                ?>
                                <td>
                                    <b>Waktu Pengerjaan</b> <br>
                                    @if ($duration > 1)
                                        {{ $duration }} jam
                                    @endif
                                    {{ $duration_minutes }} menit
                                </td>
                                <td></td>
                                </td>
                            <tr>
                                <td colspan="4">
                                    <b>Catatan Tambahan</b><br>
                                    {{ $maintenance_asset->remark ?? 'Tidak ada catatan' }}
                                </td>
                            </tr>
                            @if (isset($maintenance_asset->pending_remark))
                                <tr>
                                    <td colspan="4">
                                        <b>Catatan Ditunda</b><br>
                                        {{ $maintenance_asset->pending_remark }}
                                    </td>
                                </tr>
                            @endif
                            @if (isset($maintenance_asset->maintenanceAssetComplaintInformation))
                                <tr>
                                    <td colspan="1">
                                        <b>Masalah Komplain</b><br>
                                        {{ $maintenance_asset->maintenanceAssetComplaintInformation->problem_note }}
                                    </td>
                                    <td colspan="3">
                                        <b>Informasi</b><br>
                                        {{ $maintenance_asset->maintenanceAssetComplaintInformation->other_information }}<br>
                                        @foreach ($maintenance_asset->maintenanceAssetComplaintInformation->maintenanceAssetComplaintImage as $row)
                                            {!! isset($row->photo)
                                                ? " <a href='" .
                                                    $row->photo->generateUrl()->url .
                                                    "'><img src='" .
                                                    $row->photo->generateUrl()->url .
                                                    "' width='130px' /></a>"
                                                : " <a href='" . url('img/no_picture.png') . "'><img src='" . url('img/no_picture.png') . "' width='130px' /></a>" !!}
                                        @endforeach
                                    </td>
                                </tr>
                            @endif
                        </table>
                        <br>
                        <table class="table">
                            <tr>
                                <th width="20%">Pengecekan</th>
                                <th width="40%">Sebelum</th>
                                <th width="40%">Sesudah</th>
                            </tr>
                            @foreach ($maintenance_asset->maintenanceAssetReport as $maintenance_asset_report)
                                <tr>
                                    <td>{{ $maintenance_asset_report->maintenanceAssetHandlingType->name }}<br>({{ $maintenance_asset_report->maintenanceAssetHandlingType->description }})<br>
                                    </td>
                                    <td>{{ $maintenance_asset_report->maintenanceAssetHandlingType->unit_of_measure }} :
                                        {{ $maintenance_asset_report->remark_before_maintenance }} <br></td>
                                    <td>{{ $maintenance_asset_report->maintenanceAssetHandlingType->unit_of_measure }} :
                                        {{ $maintenance_asset_report->remark_after_maintenance }}</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        @foreach ($maintenance_asset_report->maintenanceAssetReportImageBefore as $row)
                                            {!! isset($row->photo)
                                                ? " <a href='" .
                                                    $row->photo->generateUrl()->url .
                                                    "'><img src='" .
                                                    $row->photo->generateUrl()->url .
                                                    "' width='130px' /></a>"
                                                : " <a href='" . url('img/no_picture.png') . "'><img src='" . url('img/no_picture.png') . "' width='130px' /></a>" !!}
                                        @endforeach
                                    </td>
                                    <td>

                                        @foreach ($maintenance_asset_report->maintenanceAssetReportImageAfter as $row)
                                            {!! isset($row->photo)
                                                ? " <a href='" .
                                                    $row->photo->generateUrl()->url .
                                                    "'><img src='" .
                                                    $row->photo->generateUrl()->url .
                                                    "' width='130px' /></a>"
                                                : " <a href='" . url('img/no_picture.png') . "'><img src='" . url('img/no_picture.png') . "' width='130px' /></a>" !!}
                                        @endforeach
                                    </td>

                                </tr>
                            @endforeach
                        </table>

                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
@stop

@section('js')
    <script src="{{ asset('js/page/page-maintenance-asset-detail.js?v=4') }}"></script>
@stop
