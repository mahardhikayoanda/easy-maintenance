<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>

<head>

    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
    <title>Performa Housekeeping</title>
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
                    <img src='{{ public_path('img/maxima-logo.png') }}' width='50px'>
                </td>
                <td height="22" align="center" valign=middle>
                    <font size=4 color="#000000">PERFORMA HOUSEKEEPING</font><br>
                    <font color="#000000">{{ $data['housekeeping']->name }}</font><br>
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
                    <font color="#000000">TUGAS SELESAI</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=4 align="center" valign=middle>
                    <font color="#000000">TOTAL TUGAS</font>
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
                    <font color="#000000">{{ $data['finished_task']['schedule'] }}</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">{{ $data['finished_task']['complaint'] }}</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">{{ $data['total_task']['schedule'] }}</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=2 align="center" valign=middle>
                    <font color="#000000">{{ $data['total_task']['complaint'] }}</font>
                </td>
            </tr>
            <tr>
                <td colspan=9 height="19" align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
            </tr>
            <tr>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=4 height="19" align="center" valign=middle>
                    <font color="#000000">TINGKAT KETEPATAN WAKTU</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=4 align="center" valign=middle>
                    <font color="#000000">RATA-RATA DURASI PENGERJAAN</font>
                </td>
            </tr>
            <tr>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=4 height="19" align="center" valign=middle>
                    <font color="#000000">{{ $data['ontime_rate'] }}%</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=4 align="center" valign=middle>
                    <font color="#000000">{{ $data['avg_duration'] }} menit</font>
                </td>
            </tr>
            <tr>
                <td colspan=9 height="19" align="center" valign=middle>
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
                    <font color="#000000">DAFTAR TUGAS TERJADWAL</font>
                </td>
                <td align="center" valign=middle>
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    rowspan=2 align="center" valign=middle>
                    <font color="#000000">NO</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=3 align="center" valign=middle>
                    <font color="#000000">DAFTAR TUGAS KOMPLAIN</font>
                </td>
            </tr>
            <tr>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle>
                    <font color="#000000">JUDUL UPKEEP</font>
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
                    <font color="#000000">JUDUL UPKEEP</font>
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
            @php($max_loop_data = count($data['upkeep_schedule']) > count($data['upkeep_complaint']) ? $data['upkeep_schedule'] : $data['upkeep_complaint'])
            @foreach ($max_loop_data as $index => $row)
                <tr>
                    @if (isset($data['upkeep_schedule'][$index]))
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            height="19" align="center" valign=middle sdval="1" sdnum="1033;">
                            <font color="#000000">{{ $index + 1 }}</font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle>
                            <font color="#000000">{{ $data['upkeep_schedule'][$index]->upkeepTitle->title ?? '-' }}
                            </font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle sdnum="1033;1033;M/D/YYYY">
                            <font color="#000000">
                                {{ Carbon\Carbon::parse((int) $data['upkeep_schedule'][$index]->datetime)->addHours(7)->format('d/m/Y H:i:s') }}
                            </font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle>
                            <font color="#000000">{{ $data['upkeep_schedule'][$index]->upkeep_status }}</font>
                        </td>
                    @else
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle sdval="1" sdnum="1033;">
                            <font color="#000000"></font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle>
                            <font color="#000000"></font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle sdnum="1033;1033;M/D/YYYY">
                            <font color="#000000"></font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle>
                            <font color="#000000"></font>
                        </td>
                    @endif

                    <td align="center" valign=middle>
                        <font color="#000000"><br></font>
                    </td>

                    @if (isset($data['upkeep_complaint'][$index]))
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle sdval="1" sdnum="1033;">
                            <font color="#000000">{{ $index + 1 }}</font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle>
                            <font color="#000000">{{ $data['upkeep_complaint'][$index]->upkeepTitle->title ?? '-' }}
                            </font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle sdnum="1033;1033;M/D/YYYY">
                            <font color="#000000">
                                {{ Carbon\Carbon::parse((int) $data['upkeep_complaint'][$index]->datetime)->addHours(7)->format('d/m/Y H:i:s') }}
                            </font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle>
                            <font color="#000000">{{ $data['upkeep_complaint'][$index]->upkeep_status }}</font>
                        </td>
                    @else
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle sdval="1" sdnum="1033;">
                            <font color="#000000"></font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle>
                            <font color="#000000"></font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle sdnum="1033;1033;M/D/YYYY">
                            <font color="#000000"></font>
                        </td>
                        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                            align="center" valign=middle>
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
