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
        .list-maintenance-table td {
            font-size: 13px !important;
            padding: 3px;
        }
        .site-info-table td {
            font-size: 13px !important;
            font-weight: 900;
            padding: 4px;
        }
    </style>

</head>

<body>
    <div class="title-segment">
        <table class="title-table" cellspacing="0" width="100%">
            <tr valign="middle">
                <td width="10%">
                    <img src='{{ public_path("img/maxima-logo.png") }}' width='50px' >
                </td>
                <td>
                    <h2> E Maintenance Report</h2>
                </td>
            </tr>
        </table>
    </div>
    <hr>
    <div class="info-segment">
        <br>
        <table class="site-info-table" cellspacing="0" border="1px solid black" width="100%">
            <tr>
                <td width="20%">
                    Site
                </td>
                <td width="80%">
                    {{ $site->name ?? 'All Site' }}
                </td>
            </tr>
            <tr>
                <td width="20%">
                    Period
                </td>
                <td width="80%">
                    {{ Carbon\Carbon::parse((int)$maintenance_date_range[0])->addHours(7)->format('d F Y') }} {{ (isset($maintenance_date_range[1]) ? ' - ' . Carbon\Carbon::parse((int)$maintenance_date_range[1])->addHours(7)->format('d F Y') : '') }}
                </td>
            </tr>
            <tr>
                <td align="center" colspan="2">
                    Schedule
                </td>
            </tr>
            <tr>
                <td width="20%">
                    Finish
                </td>
                <td width="80%">
                    {{ $total_schedule_finish }}
                </td>
            </tr>
            <tr>
                <td width="20%">
                    Pending
                </td>
                <td width="80%">
                    {{ $total_schedule_pending }}
                </td>
            </tr>
            <tr>
                <td width="20%">
                    Total
                </td>
                <td width="80%">
                    {{ $total_schedule }}
                </td>
            </tr>
            <tr>
                <td align="center" colspan="2">
                    Complaint
                </td>
            </tr>
            <tr>
                <td width="20%">
                    Finish
                </td>
                <td width="80%">
                    {{ $total_complaint_finish }}
                </td>
            </tr>
            <tr>
                <td width="20%">
                    Pending
                </td>
                <td width="80%">
                    {{ $total_complaint_pending }}
                </td>
            </tr>
            <tr>
                <td width="20%">
                    Total
                </td>
                <td width="80%">
                    {{ $total_complaint }}
                </td>
            </tr>
        </table>

    </div>
    <hr>
    <div class="report-segment">
        <br>

        <table class="list-maintenance-table" cellspacing="0" border="1px solid black" width="100%">
            <tr>
                <th width="5%">
                    No
                </th>
                <th width="15%">
                    Date
                </th>
                <th width="20%">
                    Asset Category
                </th>
                <th width="20%">
                    Sub Category
                </th>
                <th width="30%">
                    Asset Name
                </th>
                <th width="10%">
                    Type
                </th>
                <th width="10%">
                    Status
                </th>
            </tr>
            @foreach ($data as $index => $maintenance)
            <tr>
                <td align="center">
                    {{ $index+1 }}
                </td>
                <td align="center">
                    {{ Carbon\Carbon::parse((int)$maintenance->datetime)->addHours(7)->format('d F Y') }}
                </td>
                <td align="center">
                    {{ $maintenance->maintenanceAsset[0]->siteAsset->assetCategory->name }}
                </td>
                <td align="center">
                    {{ $maintenance->maintenanceAsset[0]->siteAsset->assetSubCategory->name }}
                </td>
                <td align="center">
                    {{ $maintenance->maintenanceAsset[0]->siteAsset->name }}
                </td>
                <td align="center">
                    {{ $maintenance->maintenance_type_id == 1 ? "Schedule" : "Complaint"  }}
                </td>
                <td align="center">
                    {{ $maintenance->maintenanceAsset[0]->maintenanceAssetStatus->name }}
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</body>

</html>
