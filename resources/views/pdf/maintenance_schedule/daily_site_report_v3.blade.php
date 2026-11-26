<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>
<head>

    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1"/>
    <title></title>
    <meta name="generator" content="https://conversiontools.io" />
    <meta name="created" content="2021-12-28T18:20:38"/>
    <meta name="changed" content="2022-07-21T07:32:13"/>
    <meta name="AppVersion" content="16.0300"/>
    <meta name="DocSecurity" content="0"/>
    <meta name="HyperlinksChanged" content="false"/>
    <meta name="LinksUpToDate" content="false"/>
    <meta name="ScaleCrop" content="false"/>
    <meta name="ShareDoc" content="false"/>

    <style type="text/css">
        body,div,table,thead,tbody,tfoot,tr,th,td,p { font-family:"Calibri"; font-size:x-small;margin:0px;padding:0px} }
        html{margin:10px 10px}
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
        <colgroup width="10"></colgroup>
        <colgroup width="188"></colgroup>
        <colgroup width="176"></colgroup>
        <colgroup width="165"></colgroup>
        <colgroup width="146"></colgroup>
        <colgroup width="206"></colgroup>
        <colgroup width="170"></colgroup>
        <tr>
            <td height="50" align="left" valign=middle bgcolor="#FFFFFF"><font color="#105766"><br></font></td>
            <td style="border-bottom: 3px solid #a6ddea" align="left" valign=middle bgcolor="#227A8F"><b><font face="Arial" size=5 color="#FFFFFF"><img src='{{ public_path("/img/maxima-logo.png") }}' width='50px' /></font></b></td>
            <td style="border-bottom: 3px solid #a6ddea" colspan=2 align="left" valign=middle bgcolor="#227A8F"><b><font face="Arial" size=5 color="#FFFFFF">PT. Maxima Rei</font></b></td>
            <td style="border-bottom: 3px solid #a6ddea" align="left" valign=middle bgcolor="#227A8F"><b><font face="Arial" size=6 color="#FFFFFF"><br></font></b></td>
            <td style="border-bottom: 3px solid #a6ddea" colspan=2 align="center" valign=middle bgcolor="#227A8F"><b><font face="Arial" size=4 color="#FFFFFF">SERVICE REPORT  </font></b></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle><font color="#105766"><br></font></td>
            <td style="border-top: 3px solid #a6ddea" align="left" valign=middle><b><font face="Arial" color="#175160"><br></font></b></td>
            <td style="border-top: 3px solid #a6ddea" align="left" valign=middle><font color="#062329"><br></font></td>
            <td style="border-top: 3px solid #a6ddea" align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#105766"><br></font></td>
            <td style="border-top: 3px solid #a6ddea" align="left" valign=middle><font color="#062329"><br></font></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Site </font></b></td>
            <td align="left" valign=middle><font face="Arial" color="#175160">: {{ $maintenance_schedule->site->name }}</font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Tipe Pekerjaan </font></b></td>
            <td align="left" valign=middle><font color="#105766">: {{ $maintenance_schedule->maintenance_type_id == 1 ? "Jadwal Maintenance" : "Komplain" }}</font></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Kategori Aset </font></b></td>
            <td align="left" valign=middle><font face="Arial" color="#175160">: {{ $maintenance_asset->siteAsset->assetCategory->name ?? '-'  }}</font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Mulai Pekerjaan </font></b></td>
            <td align="left" valign=middle><font color="#105766">: {{ Carbon\Carbon::parse($maintenance_asset->start_at)->format('d F Y H:i:s') }}</font></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Sub Kategori </font></b></td>
            <td align="left" valign=middle><font face="Arial" color="#175160">: {{ $maintenance_asset->siteAsset->assetSubCategory->name ?? '-' }}</font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Selesai Pekerjaan </font></b></td>
            <td align="left" valign=middle><font color="#105766">: {{ Carbon\Carbon::parse($maintenance_asset->finish_at)->format('d F Y H:i:s') }}</font></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Merk </font></b></td>
            <td align="left" valign=middle><font face="Arial" color="#175160">: {{ $maintenance_asset->siteAsset->assetBrand->name ?? '-' }}</font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Teknisi </font></b></td>
            <td align="left" valign=middle><font color="#105766">: {{ $maintenance_asset->technician->name ?? '-' }}</font></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Kapasitas (BTUH) </font></b></td>
            <td align="left" valign=middle><font face="Arial" color="#175160">: {{ $maintenance_asset->siteAsset->capacity ?? '-' }}</font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Diperiksa &amp; disetujui </font></b></td>
            <td align="left" valign=middle><font color="#105766">: {{ $maintenance_schedule->createdBy->name }}</font></td>
        </tr>
        <tr>
            <td height="20" align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle sdnum="1033;0;@ * &quot;:&quot;"><b><font face="Arial" color="#175160">Nama Ruangan </font></b></td>
            <td align="left" valign=middle><font color="#105766">: {{ $maintenance_asset->asset_location ?? '-' }}</font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
            <td align="left" valign=middle><font color="#062329"><br></font></td>
        </tr>
        <tr>
            <td height="20"  align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle><font color="#105766"><br></font></td>
            <td align="left" valign=middle><font color="#105766"><br></font></td>
        </tr>
        <tr>
            <td height="20"  align="left" valign=middle><font color="#105766"><br></font></td>
            <td colspan=2 align="left" valign=middle bgcolor="#7ACBE0"><b><font face="Arial" color="#105766">Deskripsi Pekerjaan</font></b></td>
            <td colspan=2 align="left" valign=middle bgcolor="#7ACBE0"><b><font face="Arial" color="#105766">Sebelum</font></b></td>
            <td colspan=2 align="left" valign=middle bgcolor="#7ACBE0"><b><font face="Arial" color="#105766">Sesudah</font></b></td>
        </tr>

        @foreach ($maintenance_asset->maintenanceAssetReport as $maintenance_asset_report)
        <tr>
            <td height="20"  align="left" valign=middle><font color="#105766"><br></font></td>
            <td colspan=2 align="left" valign=middle><font face="Arial" color="#105766">{{ $maintenance_asset_report->maintenanceAssetHandlingType->name ?? '-' }} ({{ $maintenance_asset_report->maintenanceAssetHandlingType->unit_of_measure }})</font></td>
            <td colspan=2 align="left" valign=middle><font face="Arial" color="#105766">{{ $maintenance_asset_report->remark_before_maintenance ?? '-' }}</font></td>
            <td colspan=2 align="left" valign=middle><font face="Arial" color="#105766">{{ $maintenance_asset_report->remark_after_maintenance ?? '-' }}</font></td>
        </tr>
        @endforeach
        @if (isset($maintenance_asset->remark))
        <tr>
            <td height="20"  align="left" valign=middle><font color="#105766"><br></font></td>
            <td colspan=7 align="left" valign=middle bgcolor="#7ACBE0"><b><font face="Arial" color="#105766">Catatan Tambahan</font></b></td>
        </tr>
        <tr>
            <td height="20"  align="left" valign=middle></td>
            <td colspan=7 align="left" valign=middle><b><font face="Arial" color="#105766">{{ $maintenance_asset->remark }}</font></b></td>
        </tr>
        @endif
        <tr>
            <td height="20"  align="left" valign=middle><font color="#105766"><br></font></td>
            <td colspan=2 align="center" valign=middle><font color="#105766"><br></font></td>
            <td colspan=2 align="center" valign=middle><font color="#105766"><br></font></td>
            <td colspan=2 align="center" valign=middle><font color="#105766"><br></font></td>
        </tr>
        <tr>
            <td height="20"  align="left" valign=middle><font color="#105766"><br></font></td>
            <td style="border-bottom: 1px solid #ffffff" colspan=6 align="center" valign=middle bgcolor="#7ACBE0"><b><font face="Arial" color="#105766">FOTO PEKERJAAN</font></b></td>
        </tr>
        <tr>
            <td height="20"  align="left" valign=middle><font color="#105766"><br></font></td>
            <td colspan=2 align="left" valign=middle bgcolor="#7ACBE0"><b><font face="Arial" color="#105766">Deskripsi Pekerjaan</font></b></td>
            <td colspan=2 align="center" valign=middle bgcolor="#7ACBE0"><b><font face="Arial" color="#105766">Sebelum</font></b></td>
            <td colspan=2 align="center" valign=middle bgcolor="#7ACBE0"><b><font face="Arial" color="#105766">Sesudah</font></b></td>
        </tr>
        <tr>
            <td height="1" colspan="7"  align="left" valign=middle><font color="#105766"><br></font></td>
        </tr>
        @foreach ($maintenance_asset->maintenanceAssetReport as $maintenance_asset_report)
        <tr>
            <td height="10"  align="left" valign=middle><font color="#105766"><br></font></td>
            <td colspan=2 align="left" valign=middle><font face="Arial" color="#105766">{{ $maintenance_asset_report->maintenanceAssetHandlingType->name ?? '-' }}</font></td>
            <td colspan=2 align="center" valign=middle><font color="#105766">   @foreach ($maintenance_asset_report->maintenanceAssetReportImageBefore as $row)
                {!! (isset($row->photo)) ?
                    "<img src='". storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension) ."' width='100px' />"
                    :
                    "<img src='".public_path('img/no_picture.png')."' width='100px'  />" !!}
                    @endforeach</font></td>
            <td colspan=2 align="center" valign=middle><font color="#105766">  @foreach ($maintenance_asset_report->maintenanceAssetReportImageAfter as $row)
                {!! (isset($row->photo)) ?
                    "<img src='" . storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension) . "'' width='100px' />"
                    :
                    "<img src='".public_path('img/no_picture.png')."' width='70px'  />" !!}
                    @endforeach</font></td>
        </tr>

        @endforeach
    </table>

    <div class="page-break"></div>
    <!-- ************************************************************************** -->

@endforeach
@endforeach
</body>
</html>
