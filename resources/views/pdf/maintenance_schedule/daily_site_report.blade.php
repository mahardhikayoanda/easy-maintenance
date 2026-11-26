
<html>
<head>
    <style>
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    @foreach ($data as $index => $maintenance_schedule)
    @foreach ($maintenance_schedule->maintenanceAsset as $index => $maintenance_asset)
    <table class="table no-border">
        <tr>
            <td><b>Maintenance No.</b><br>{{ $maintenance_schedule->maintenance_no }}</td>
            <td><b>Site</b><br>{{ $maintenance_schedule->site->name }}</td>
            <td><b>Address</b><br>{{ $maintenance_schedule->site->address }}</td>
            <td><b>Date Time</b><br>{{ Carbon\Carbon::parse($maintenance_schedule->datetime)->format('d F Y H:i:s') }}</td>
        </tr>
        <tr>
            <td><b>Aset</b><br>{{ $maintenance_asset->siteAsset->name ?? '-' }}</td>
            <td><b>Ruangan</b><br>{{ $maintenance_asset->asset_location ?? '-' }}</td>
            <td><b>Merk</b><br>{{ $maintenance_asset->siteAsset->assetBrand->name ?? '-' }}</td>
            <td><b>Type</b><br>{{ $maintenance_asset->siteAsset->asset_type ?? '-' }}</td>
        </tr>
        <tr>
            <td><b>Waktu mulai</b><br>{{ Carbon\Carbon::parse($maintenance_asset->start_at)->format('d F Y H:i:s') }}</td>
            <td><b>Waktu Selesai</b><br>{{ Carbon\Carbon::parse($maintenance_asset->finish_at)->format('d F Y H:i:s') }}</td>
            <td></td>
            <td></td>
        </td>
        <tr>
            <td colspan="4">
                <b>Catatan Tambahan</b><br>
                {{ $maintenance_asset->remark ?? "Tidak ada catatan" }}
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
                {!! (isset($row->photo)) ?
                    " <a href='".$row->photo->generateUrl()->url."'><img src='".$row->photo->generateUrl()->url."' width='130px' /></a>"
                    :
                    " <a href='".url('img/no_picture.png')."'><img src='".url('img/no_picture.png')."' width='130px' /></a>" !!}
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
                <td>{{ $maintenance_asset_report->maintenanceAssetHandlingType->name ?? '-' }}</td>
                <td>{{ $maintenance_asset_report->maintenanceAssetHandlingType->unit_of_measure }} : {{ $maintenance_asset_report->remark_before_maintenance ?? '-' }} <br></td>
                <td>{{ $maintenance_asset_report->maintenanceAssetHandlingType->unit_of_measure }} : {{ $maintenance_asset_report->remark_after_maintenance ?? '-' }}</td>
            </tr>
            <tr>
                <td></td>
                <td>
                    @foreach ($maintenance_asset_report->maintenanceAssetReportImageBefore as $row)
                    {!! (isset($row->photo)) ?
                        "<img src='". storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension) ."' width='130px' />"
                        :
                        "<img src='".url('img/no_picture.png')."' width='130px' />" !!}
                        @endforeach
                    </td>
                    <td>

                        @foreach ($maintenance_asset_report->maintenanceAssetReportImageAfter as $row)
                        {!! (isset($row->photo)) ?
                            "<img src='" . storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension) . "'' width='130px' />"
                            :
                            "<img src='".asset('img/no_picture.png')."' width='130px' />" !!}
                            @endforeach
                        </td>

                    </tr>
                    @endforeach
                </table>
                <div class="page-break"></div>
                @endforeach
                @endforeach
            </body>
            </html>
