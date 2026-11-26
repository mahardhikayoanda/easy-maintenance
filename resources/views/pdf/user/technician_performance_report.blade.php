<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>

<head>

    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
    <title></title>
    <meta name="generator" content="https://conversiontools.io" />
    <meta name="author" content="Naufaldie Adikusumah" />
    <meta name="created" content="2023-11-27T12:39:00" />
    <meta name="changedby" content="iqballazuardy" />
    <meta name="changed" content="2023-11-29T12:32:17" />
    <meta name="KSOProductBuildVer" content="1033-5.4.4.8063" />

    <style type="text/css">
        body,
        div,
        table,
        thead,
        tbody,
        tfoot,
        tr,
        th,
        td,
        p {
            font-family: "Calibri";
            font-size: x-small
        }

        a.comment-indicator:hover+comment {
            background: #ffd;
            position: absolute;
            display: block;
            border: 1px solid black;
            padding: 0.5em;
        }

        a.comment-indicator {
            background: red;
            display: inline-block;
            border: 1px solid black;
            width: 0.5em;
            height: 0.5em;
        }

        comment {
            display: none;
        }

        .title-segment {
            width: 100%;
        }

        .info-segment {
            width: 100%;
        }

        .report-segment {
            width: 100%;
        }
    </style>

</head>

<body>
    <div class="title-segment">
        <table class="title-table" cellspacing="0" width="100%">
            <tr>
                <td width="5%" height="22" align="center" valign=middle>
                    <img src='{{ public_path("img/maxima-logo.png") }}' width='50px'>
                </td>
                <td height="22" align="center" valign=middle>
                    <font size=4 color="#000000">PERFORMA PETUGAS</font><br>
                    <font color="#000000">{{ $data['technician']->name }}</font><br>
                    <font color="#000000">{{ $data['date_range']['start'] }} - {{ $data['date_range']['end'] }}</font>
                </td>
            </tr>
        </table>
    </div>
    <hr>
    <div class="info-segment">
        <br>
        <table cellspacing="0" border="0" width="100%">
            <tr>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=4 height="19" align="center" valign=middle>
                    <font color="#000000">PEKERJAAN SELESAI</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=4 align="center" valign=middle>
                    <font color="#000000">PEKERJAAN TUNDA</font>
                </td>
            </tr>
            <tr>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 height="19" align="center" valign=middle>
                    <font color="#000000">TERJADWAL</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">KOMPLAIN</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">TERJADWAL</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">KOMPLAIN</font>
                </td>
            </tr>
            <tr>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 height="19" align="center" valign=middle>
                    <font color="#000000">{{ $data['pekerjaan_selesai']['terjadwal'] }}</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">{{ $data['pekerjaan_selesai']['komplain'] }}</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">{{ $data['pekerjaan_tunda']['terjadwal'] }}</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">{{ $data['pekerjaan_tunda']['komplain'] }}</font>
                </td>
            </tr>
            <tr>
                <td colspan=4 height="19" align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td colspan=4 align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
            </tr>
            <tr>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    rowspan=2 height="37" align="center" valign=middle>
                    <font color="#000000">NO</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=3 align="center" valign=middle>
                    <font color="#000000">DAFTAR PEKERJAAN TERJADWAL</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    rowspan=2 align="center" valign=middle>
                    <font color="#000000">No</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=3 align="center" valign=middle>
                    <font color="#000000">DAFTAR PEKERJAAN KOMPLAIN</font>
                </td>
            </tr>
            <tr>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle>
                    <font color="#000000">NAMA ASET</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle>
                    <font color="#000000">TANGGAL</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle>
                    <font color="#000000">STATUS</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle>
                    <font color="#000000">NAMA ASET</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle>
                    <font color="#000000">TANGGAL</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle>
                    <font color="#000000">STATUS</font>
                </td>
            </tr>
            @php($max_loop_data = count($data['pekerjaan_terjadwal']) > count($data['pekerjaan_komplain']) ?
            $data['pekerjaan_terjadwal'] : $data['pekerjaan_komplain'])
            @foreach ($max_loop_data as $index => $row)
            <tr>
                @if (isset($data['pekerjaan_terjadwal'][$index]))
                <td height="19" align="center" valign=middle sdval="1" sdnum="1033;">
                    <font color="#000000">{{ $index+1 }}</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000">{{ $data['pekerjaan_terjadwal'][$index]->maintenanceAsset[0]->siteAsset->name
                        }}</font>
                </td>
                <td align="center" valign=middle sdnum="1033;1033;M/D/YYYY">
                    <font color="#000000">{{ Carbon\Carbon::parse((int)
                        $data['pekerjaan_terjadwal'][$index]->datetime)->addHours(7)->format('d/m/Y H:i:s') }}</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000">
                        {{$data['pekerjaan_terjadwal'][$index]->maintenanceAsset[0]->maintenanceAssetStatus->name }}
                    </font>
                </td>
                @else
                <td align="center" valign=middle sdval="1" sdnum="1033;">
                    <font color="#000000"></font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"></font>
                </td>
                <td align="center" valign=middle sdnum="1033;1033;M/D/YYYY">
                    <font color="#000000"></font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"></font>
                </td>
                @endif

                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>

                @if (isset($data['pekerjaan_komplain'][$index]))
                <td align="center" valign=middle sdval="1" sdnum="1033;">
                    <font color="#000000">{{ $index+1 }}</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000">{{ $data['pekerjaan_komplain'][$index]->maintenanceAsset[0]->siteAsset->name
                        }}</font>
                </td>
                <td align="center" valign=middle sdnum="1033;1033;M/D/YYYY">
                    <font color="#000000">{{ Carbon\Carbon::parse((int)
                        $data['pekerjaan_komplain'][$index]->datetime)->addHours(7)->format('d/m/Y H:i:s') }}</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000">
                        {{$data['pekerjaan_komplain'][$index]->maintenanceAsset[0]->maintenanceAssetStatus->name }}
                    </font>
                </td>
                @else
                <td align="center" valign=middle sdval="1" sdnum="1033;">
                    <font color="#000000"></font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"></font>
                </td>
                <td align="center" valign=middle sdnum="1033;1033;M/D/YYYY">
                    <font color="#000000"></font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"></font>
                </td>
                @endif
            </tr>
            @endforeach
        </table>
    </div>
    <!-- ************************************************************************** -->
</body>

</html>
