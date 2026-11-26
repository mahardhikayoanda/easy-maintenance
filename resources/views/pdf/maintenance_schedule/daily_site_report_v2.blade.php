<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>
<head>

    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1"/>
    <title></title>
    <meta name="generator" content="https://conversiontools.io" />
    <meta name="author" content="Microsoft Office User"/>
    <meta name="created" content="2022-06-15T07:35:55"/>
    <meta name="changedby" content="Microsoft Office User"/>
    <meta name="changed" content="2022-06-15T08:09:17"/>
    <meta name="AppVersion" content="16.0300"/>
    <meta name="DocSecurity" content="0"/>
    <meta name="HyperlinksChanged" content="false"/>
    <meta name="LinksUpToDate" content="false"/>
    <meta name="ScaleCrop" content="false"/>
    <meta name="ShareDoc" content="false"/>

    <style type="text/css">
        body,div,table,thead,tbody,tfoot,tr,th,td,p { font-family:"Calibri"; font-size:small }
        a.comment-indicator:hover + comment { background:#ffd; position:absolute; display:block; border:1px solid black; padding:0.5em;  }
        a.comment-indicator { background:red; display:inline-block; border:1px solid black; width:0.5em; height:0.5em;  }
        comment { display:none;  }
        .page-break {
            page-break-after: always;
        }
    </style>

</head>

<body>
    @foreach ($data as $index => $maintenance_schedule)
    @foreach ($maintenance_schedule->maintenanceAsset as $index => $maintenance_asset)
    <table cellspacing="0" border="0" width="100%">
        <colgroup width="184"></colgroup>
        <colgroup width="118"></colgroup>
        <colgroup width="106"></colgroup>
        <colgroup width="125"></colgroup>
        <tr>
            <td height="47" align="left" valign=middle><font size=2 color="#000000"><img src='{{ public_path("/img/maxima.png") }}' width='130px' /></font></td>
            <td colspan=3 align="left" valign=middle><b><font face="Arial" size=4 color="#000000">SERVICE REPORT</font></b></td>
        </tr>
        <tr>
            <td colspan=4 height="20" align="center" valign=middle><b><font size=2 color="#000000"><br></font></b></td>
        </tr>
        <tr>
            <td height="25" align="left" valign=middle><b><font size=2 color="#000000">Site</font></b></td>
            <td align="left" valign=middle><font size=2 color="#000000">{{ $maintenance_schedule->site->name }}</font></td>
            <td align="left" valign=middle><b><font size=2 color="#000000">Tipe Pekerjaan</font></b></td>
            <td align="left" valign=middle><font size=2 color="#000000"><b>{{ $maintenance_schedule->maintenance_type_id == 1 ? "Jadwal Maintenance" : "Komplain" }}</b></font></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><b><font size=2 color="#000000">Kategori Aset</font></b></td>
            <td align="left" valign=middle><font size=2 color="#000000">{{ $maintenance_asset->siteAsset->assetCategory->name ?? '-'  }}</font></td>
            <td align="left" valign=middle><b><font size=2 color="#000000">Mulai</font></b></td>
            <td align="left" valign=middle sdval="44711.5833333333" sdnum="1033;1033;M/D/YYYY"><font size=2 color="#000000">{{ Carbon\Carbon::parse($maintenance_asset->start_at)->format('d F Y H:i:s') }}</font></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><b><font size=2 color="#000000">Sub Kategori</font></b></td>
            <td align="left" valign=middle><font size=2 color="#000000">{{ $maintenance_asset->siteAsset->assetSubCategory->name ?? '-' }}</font></td>
            <td align="left" valign=middle><b><font size=2 color="#000000">Selesai</font></b></td>
            <td align="left" valign=middle sdval="44711" sdnum="1033;1033;M/D/YYYY"><font size=2 color="#000000">{{ Carbon\Carbon::parse($maintenance_asset->finish_at)->format('d F Y H:i:s') }}</font></td>
        </tr>
        <tr>
            <td height="21" align="left" valign=middle><b><font size=2 color="#000000">Merk</font></b></td>
            <td align="left" valign=middle><font size=2 color="#000000">{{ $maintenance_asset->siteAsset->assetBrand->name ?? '-' }}</font></td>
            <td align="left" valign=middle><b><font size=2 color="#000000">Teknisi</font></b></td>
            <td align="left" valign=middle><font size=2 color="#000000">{{ $maintenance_asset->technician->name ?? '-' }}</font></td>
        </tr>
        <tr>
            <td height="40" align="left" valign=middle><b><font size=2 color="#000000">Kapasitas (BTUH)</font></b></td>
            <td align="left" valign=middle sdval="10000" sdnum="1033;0;0"><font size=2 color="#000000">{{ $maintenance_asset->siteAsset->capacity ?? '-' }}</font></td>
            <td align="left" valign=middle><b><font size=2 color="#000000">Diperiksa &amp; Disetujui</font></b></td>
            <td align="left" valign=middle><font size=2 color="#000000">{{ $maintenance_schedule->createdBy->name }}</font></td>
        </tr>
        <tr>
            <td height="21" align="left" valign=middle><b><font size=2 color="#000000">Nama Ruangan</font></b></td>
            <td align="left" valign=middle><font size=2 color="#000000">{{ $maintenance_asset->asset_location ?? '-' }}</font></td>
            <td align="left" valign=middle><font color="#000000"><br></font></td>
            <td align="left" valign=middle><font color="#000000"><br></font></td>
        </tr>
        <tr>
            <td height="21" align="left" valign=middle><font size=2 color="#000000"><br></font></td>
            <td align="left" valign=middle><font color="#000000"><br></font></td>
            <td align="left" valign=middle><font color="#000000"><br></font></td>
            <td align="left" valign=middle><font color="#000000"><br></font></td>
        </tr>
        <tr>
            <td colspan=2 height="21" align="center" valign=middle bgcolor="#6FA8DC"><b><font size=2 color="#000000">Deskripsi Pemeriksaan</font></b></td>
            <td align="center" valign=middle bgcolor="#6FA8DC"><b><font size=2 color="#000000">Sebelum</font></b></td>
            <td align="center" valign=middle bgcolor="#6FA8DC"><b><font size=2 color="#000000">Sesudah</font></b></td>
        </tr>
        @foreach ($maintenance_asset->maintenanceAssetReport as $maintenance_asset_report)
        <tr>
            <td colspan=2 height="21" align="center" valign=middle><font size=2 color="#000000">{{ $maintenance_asset_report->maintenanceAssetHandlingType->name ?? '-' }} ({{ $maintenance_asset_report->maintenanceAssetHandlingType->unit_of_measure }})</font></td>
            <td align="center" valign=middle sdval="1" sdnum="1033;"><font size=2 color="#000000">{{ $maintenance_asset_report->remark_before_maintenance ?? '-' }}</font></td>
            <td align="center" valign=middle sdval="2" sdnum="1033;"><font size=2 color="#000000">{{ $maintenance_asset_report->remark_after_maintenance ?? '-' }}</font></td>
        </tr>
        @endforeach
        <tr>
            <td colspan=4 height="21" align="center" valign=middle><font size=2 color="#000000"><br></font></td>
        </tr>
        <tr>
            <td colspan=4 height="21" align="center" valign=middle><b><font color="#000000">FOTO PEKERJAAN</font></b></td>
        </tr>
        <tr>
            <td colspan=2 height="21" align="left" valign=middle><font size=2 color="#000000">DESKRIPSI</font></td>
            <td align="left" valign=middle><font size=2 color="#000000">SEBELUM</font></td>
            <td align="left" valign=middle><font size=2 color="#000000">SESUDAH</font></td>
        </tr>
        @foreach ($maintenance_asset->maintenanceAssetReport as $maintenance_asset_report)
        <tr>
            <td colspan=2 height="21" align="left" valign=middle><font size=2 color="#000000">{{ $maintenance_asset_report->maintenanceAssetHandlingType->name ?? '-' }}</font></td>
            <td align="left" valign=middle sdval="1" sdnum="1033;">
                @foreach ($maintenance_asset_report->maintenanceAssetReportImageBefore as $row)
                {!! (isset($row->photo)) ?
                    "<img src='". storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension) ."' width='130px' />"
                    :
                    "<img src='".public_path('img/no_picture.png')."' width='130px' />" !!}
                    @endforeach
                </td>
                <td align="left" valign=middle sdval="2" sdnum="1033;">
                    @foreach ($maintenance_asset_report->maintenanceAssetReportImageAfter as $row)
                    {!! (isset($row->photo)) ?
                        "<img src='" . storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension) . "'' width='130px' />"
                        :
                        "<img src='".public_path('img/no_picture.png')."' width='130px' />" !!}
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
