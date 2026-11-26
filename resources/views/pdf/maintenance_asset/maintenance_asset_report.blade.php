<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>
<head>

    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1"/>
    <title></title>
    <meta name="generator" content="https://conversiontools.io" />
    <meta name="author" content="Naufaldie Adikusumah"/>
    <meta name="created" content="2023-03-21T09:02:42"/>
    <meta name="changedby" content="Naufaldie Adikusumah"/>
    <meta name="changed" content="2023-03-21T09:15:56"/>
    <meta name="AppVersion" content="16.0300"/>
    <meta name="DocSecurity" content="0"/>
    <meta name="HyperlinksChanged" content="false"/>
    <meta name="LinksUpToDate" content="false"/>
    <meta name="ScaleCrop" content="false"/>
    <meta name="ShareDoc" content="false"/>

    <style type="text/css">
        html{margin:10px 10px}
        body,div,table,thead,tbody,tfoot,tr,th,td,p { font-family:"Calibri"; font-size:x-small }
        a.comment-indicator:hover + comment { background:#ffd; position:absolute; display:block; border:1px solid black; padding:0.5em;  }
        a.comment-indicator { background:red; display:inline-block; border:1px solid black; width:0.5em; height:0.5em;  }
        comment { display:none;  }

        .title-segment {
            width:100%;
        }
        .info-segment {
            width:100%;
        }
        .report-segment {
            width:100%;
        }
        .site-info-table {
        }
        .site-info-table td {
            font-size: 14px !important;
            font-weight: 900;
            padding: 5px;
        }
    </style>

</head>

<body>
    <div class="title-segment">
        <table class="title-table" cellspacing="0" width="100%">
            <tr valign="middle">
                <td width="10%">
                    @if($data->maintenanceSchedule->site->photo_id!=null)
                    @php($image_url = "app/public/".$data->maintenanceSchedule->site->photo->location."/".$data->maintenanceSchedule->site->photo->name.".".$data->maintenanceSchedule->site->photo->extension)
                    <img src="{{ storage_path($image_url) }}" width='50px' >
                    @else
                    <img src='{{ public_path("img/maxima-logo.png") }}' width='50px' >
                    @endif
                </td>
                <td>
                    <h2> {{ $data->maintenanceSchedule->site->name }}<br><small style="font-weight:400">(Supported by easy maintenance)</small></h2>
                </td>
            </tr>
        </table>
    </div>
    <hr>
    <div class="info-segment">
        <br>
        <table class="site-info-table" cellspacing="0" border="0" width="100%">
            <tr>
                <td>Site</td>
                <td>: {{ $data->maintenanceSchedule->site->name }}</td>
                <td></td>
                <td>Ordered By</td>
                <td>: {{ $data->maintenanceSchedule->createdBy->name }}</td>
                <td rowspan="4">
                    <img src='{{ storage_path("app/public$qr_image") }}' width='120px' >
                </td>
            </tr>
            <tr>
                <td>Asset Name</td>
                <td>: {{ $data->siteAsset->name }}</td>
                <td></td>
                <td>Approved By</td>
                @if ($data->approved_by !== null)
                <td>: {{ ($data->approved_by < 0) ? 'Auto Approve' : (isset($data->approvedBy) ? $data->approvedBy->name : '-') }} </td>
                @else
                <td>: - </td>
                @endif
            </tr>
            <tr>
                <td>Service Type</td>
                <td>: {{ ($data->maintenanceSchedule->maintenance_type_id == 1) ? "Schedule" : "Complaint" }}</td>
                <td></td>
                <td>Start</td>
                <td>: {{ Carbon\Carbon::parse($data->start_at)->addHours(7)->format('d F Y, H:i:s') }}</td>
            </tr>
            <tr>
                <td>Technician</td>
                <td>: {{ $data->technician->name }}</td>
                <td></td>
                <td>Finish</td>
                <td>: {{ Carbon\Carbon::parse($data->finish_at)->addHours(7)->format('d F Y, H:i:s') }}</td>
            </tr>
            <tr>
                <td >Catatan Tambahan</td>
                <td colspan=4>: {{ $data->remark }}</td>
            </tr>
        </table>

    </div>
    <hr>
    <div class="report-segment">
        <table class="site-info-table" cellspacing="0" border="1px" width="100%">
            <tr>
                <th width="20%" align="center">Job Description</th>
                <th width="40%" align="center" colspan="2">Before</th>
                <th width="40%"  align="center" colspan="2">After</th>
            </tr>
            @foreach ($data->maintenanceAssetReport as $maintenance_asset_report)
            <tr>
                <td width="20%">{{ $maintenance_asset_report->maintenanceAssetHandlingType->name }}<br>({{ $maintenance_asset_report->maintenanceAssetHandlingType->description }})</td>
                <td width="15%" style="max-width:150px;word-wrap: break-word">{{ $maintenance_asset_report->maintenanceAssetHandlingType->unit_of_measure }}: {{ $maintenance_asset_report->remark_before_maintenance ?? '-' }}</td>
                <td align="center" width="25%">
                    @foreach ($maintenance_asset_report->maintenanceAssetReportImageBefore as $row)
                    {!! (isset($row->photo)) ?
                        "<img src='". storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension) ."' width='100px' />"
                        :
                        "<img src='".public_path('img/no_picture.png')."' width='100px'  />" !!}
                        @endforeach
                    </td>
                    <td width="15%" style="max-width:150px;word-wrap: break-word">{{ $maintenance_asset_report->maintenanceAssetHandlingType->unit_of_measure }}: {{ $maintenance_asset_report->remark_after_maintenance ?? '-' }}</td>
                    <td align="center" width="25%">
                        @foreach ($maintenance_asset_report->maintenanceAssetReportImageAfter as $row)
                        {!! (isset($row->photo)) ?
                            "<img src='" . storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension) . "'' width='100px' />"
                            :
                            "<img src='".public_path('img/no_picture.png')."' width='70px'  />" !!}
                            @endforeach

                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </body>
    </html>
