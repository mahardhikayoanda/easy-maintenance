<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>

<head>

    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
    <title></title>
    <meta name="generator" content="https://conversiontools.io" />
    <meta name="author" content="Naufaldie Adikusumah" />
    <meta name="created" content="2023-11-29T05:24:16" />
    <meta name="changedby" content="Naufaldie Adikusumah" />
    <meta name="changed" content="2023-11-29T07:50:34" />
    <meta name="AppVersion" content="16.0300" />
    <meta name="DocHousekeeping" content="0" />
    <meta name="HyperlinksChanged" content="false" />
    <meta name="LinksUpToDate" content="false" />
    <meta name="ScaleCrop" content="false" />
    <meta name="ShareDoc" content="false" />

    <style type="text/css">
        html {
            margin: 20px 20px
        }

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
    </style>

</head>

<body>
    <table cellspacing="0" border="0" width="100%">

        <tr>
            <td colspan=2 align="center" valign=middle>
                <img src='{{ public_path("img/maxima-logo.png") }}' width='50px'>
            </td>
            <td colspan=2 align="center" valign=middle><b>
                    <font color="#000000">
                        <h1>Housekeeping Maintenance Report</h1>
                    </font>
                </b></td>
            <td colspan=2 align="center" valign=middle>
                @if($data->area->areaHousekeepingArea[0]->area->site->photo!=null)
                @php($image_url =
                "app/public/".$data->area->areaHousekeepingArea[0]->area->site->photo->location."/".$data->area->areaHousekeepingArea[0]->area->site->photo->name.".".$data->area->areaHousekeepingArea[0]->area->site->photo->extension)
                <img src="{{ storage_path($image_url) }}" width='50px'>
                @else
                <img src='{{ public_path("img/maxima-logo.png") }}' width='50px'>
                @endif
            </td>
            <td colspan=2 align="center" valign=middle>
                <img src='{{ storage_path("app/public$qr_image") }}' width='70px'>
            </td>
        </tr>

        <tr>
            <td colspan="8">
                <hr>
            </td>
        </tr>
        <tr>
            <td colspan=8 height="20" align="center" valign=middle><b>
                    <font color="#000000">LAPORAN KEJADIAN</font>
                </b></td>
        </tr>
        <tr>
            <td height="19" align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Dilaporkan, telah terjadi :</font>
            </td>
            <td colspan=6 align="center" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
            <td height="19" align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Kejadian</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">{{ $data->incident }}</font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Lokasi</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">{{ $data->area->areaHousekeepingArea[0]->area->site->name }}</font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Area</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">{{ $data->area->areaHousekeepingArea[0]->area->name }}</font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Hari, Tanggal</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">
                    {{ Carbon\Carbon::parse((int) $data->datetime)->addHours(7)->format('l, d F Y') }}
                </font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Waktu</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">
                    {{ Carbon\Carbon::parse((int) $data->datetime)->addHours(7)->format('H:i:s') }}
                </font>
            </td>
        </tr>
        <tr>
            <td height="19" align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Disebabkan Oleh</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">
                    <font color="#000000">{{ $data->caused }}</font>
                </font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Yang Mengakibatkan</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">{{ $data->source_of_problem }}</font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Tindak Lanjut</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">{{ $data->follow_up }}</font>
            </td>
        </tr>
        <tr>
            <td colspan=2 height="19" align="left" valign=middle>
                <font color="#000000">Keterangan Tambahan</font>
            </td>
            <td colspan=6 align="left" valign=middle>
                <font color="#000000">{{ $data->remark }}</font>
            </td>
        </tr>
        <tr>
            <td height="19" align="left" valign=middle>
                <font color="#000000">Lampiran Foto</font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td colspan=6 align="center" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
            <td height="19" align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
            <td colspan=8 align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
    </table>

    @if(isset($data->image))
    <table cellspacing="0" border="0" width="100%">
        @php ($total_row = ceil(count($data->image)/4))
        @php ($image = $data->image)
        @php ($index = 0)
        @for ($i = 0; $i < $total_row; $i++)
        <tr>
            @for ($j = 0; $j < 3; $j++)
                @if (isset($image[$index]))
                <td align="center" valign=middle>
                    <font color="#000000">{!!
                        "<img src='". storage_path('app/public/'.$image[$index]->location.'/'. $image[$index]->name.".".$image[$index]->extension) ."' width='130px' />"
                    !!}</font>
                    @php($index ++)
                </td>
                @else
                <td align="center" valign=middle>
                </td>
                @endif
            @endfor
        </tr>
        @endfor
    </table>

    @else
    <table cellspacing="0" border="0" width="100%">
        <tr>
            <td align="center" valign=middle>
            </td>
        </tr>
    </table>
    @endif


    <table cellspacing="0" border="0" width="100%">
        <tr>
            <td colspan=8 align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
            <td colspan=8 align="left" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
            <td colspan=4 height="19" align="left" valign=middle>
                <font color="#000000">Dilaporkan Oleh</font>
            </td>
            <td colspan=4 align="right" valign=middle>
                <font color="#000000">Laporan Diterima Oleh</font>
            </td>
        </tr>
        <tr>
            <td colspan=4 rowspan=3 height="58" align="center" valign=middle>
                <font color="#000000"><br></font>
            </td>
            <td colspan=4 rowspan=3 align="center" valign=middle>
                <font color="#000000"><br></font>
            </td>
        </tr>
        <tr>
        </tr>
        <tr>
        </tr>
        <tr>
            <td colspan=4 height="19" align="left" valign=middle>
                <font color="#000000">{{ $data->housekeeper->name }}</font>
            </td>
            <td colspan=4 align="right" valign=middle>
                <font color="#000000">{{ $data->manager ? $data->manager->name : '-' }}</font>
            </td>
        </tr>
        <tr>
            <td colspan=4 height="19" align="left" valign=middle>
                <font color="#000000">Housekeeping</font>
            </td>
            <td colspan=4 align="right" valign=middle>
                <font color="#000000">Manager</font>
            </td>
        </tr>
    </table>
    <!-- ************************************************************************** -->
</body>

</html>
