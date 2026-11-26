<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>

<head>

    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
    <title></title>
    <meta name="generator" content="https://conversiontools.io" />
    <meta name="author" content="Naufaldie Adikusumah" />
    <meta name="created" content="2023-03-21T09:02:42" />
    <meta name="changedby" content="Naufaldie Adikusumah" />
    <meta name="changed" content="2023-03-21T09:15:56" />
    <meta name="AppVersion" content="16.0300" />
    <meta name="DocSecurity" content="0" />
    <meta name="HyperlinksChanged" content="false" />
    <meta name="LinksUpToDate" content="false" />
    <meta name="ScaleCrop" content="false" />
    <meta name="ShareDoc" content="false" />

    <style type="text/css">
        html {
            margin: 10px 10px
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

        .title-segment {
            width: 100%;
        }

        .info-segment {
            width: 100%;
        }

        .report-segment {
            width: 100%;
        }

        .site-info-table {}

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
                    @if ($data->upkeepSchedule->site->photo_id != null)
                        @php($image_url = 'app/public/' . $data->upkeepSchedule->site->photo->location . '/' . $data->upkeepSchedule->site->photo->name . '.' . $data->upkeepSchedule->site->photo->extension)
                        <img src="{{ storage_path($image_url) }}" width='50px'>
                    @else
                        <img src='{{ public_path('img/maxima-logo.png') }}' width='50px'>
                    @endif
                </td>
                <td>
                    <h2> {{ $data->area->areaLocation->site->name }}<br><small style="font-weight:400">(Supported by
                            easy maintenance)</small></h2>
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
                <td>: {{ $data->upkeepSchedule->site->name }}</td>
                <td></td>
                <td>Ordered By</td>
                <td>: {{ $data->upkeepSchedule->createdBy->name }}</td>
                <td rowspan="4">
                    <img src='{{ storage_path("app/public$qr_image") }}' width='120px'>
                </td>
            </tr>
            <tr>
                <td>Area Name</td>
                <td>: {{ $data->area->name }}</td>
                <td></td>
                <td>Approved By</td>
                @if ($data->upkeepSchedule->approved_by !== null)
                    <td>:
                        {{ $data->upkeepSchedule->approved_by < 0 ? 'Auto Approve' : (isset($data->upkeepSchedule->approvedBy) ? $data->upkeepSchedule->approvedBy->name : '-') }}
                    </td>
                @else
                    <td>: - </td>
                @endif
            </tr>
            <tr>
                <td>Service Type</td>
                <td>: {{ $data->upkeepSchedule->upkeep_type_id == 1 ? 'Schedule' : 'Complaint' }}</td>
                <td></td>
                <td>Start</td>
                <td>: {{ Carbon\Carbon::parse($data->start_at)->addHours(7)->format('d F Y, H:i:s') }}</td>
            </tr>
            <tr>
                <td>Housekeeping</td>
                <td>
                    : {{ $data->housekeepingOnAreaUpkeep->pluck('housekeeping.name')->implode(', ') }}
                </td>
                <td></td>
                <td>Finish</td>
                <td>: {{ Carbon\Carbon::parse($data->finish_at)->addHours(7)->format('d F Y, H:i:s') }}</td>
            </tr>
            <tr>
                <td>Catatan Tambahan</td>
                <td>: {{ $data->remark }}</td>
                <td></td>
                <td>Durasi</td>
                <td>: {{ $durasi }}</td>
            </tr>
        </table>

    </div>
    <hr>
    <div class="report-segment">
        <table class="site-info-table" cellspacing="0" border="1px" width="100%">
            <tr>
                <th width="20%" align="center">Job Description</th>
                <th width="40%" align="center">Remark</th>
                <th width="40%" align="center">Photo</th>
            </tr>
            @foreach ($data->upkeepScheduleAreaReports as $upkeep_schedule_area_report)
                <tr>
                    <td width="20%">
                        {{ $upkeep_schedule_area_report->checkUpItem->title ?? ($upkeep_schedule_area_report->title ?? '-') }}<br>(
                        @foreach ($upkeep_schedule_area_report->upkeepReportConditions as $reportCondition)
                            @if ($reportCondition->is_checked)
                                <strong>{{ $reportCondition->condition }}</strong>
                            @else
                                <span style="color: gray;">{{ $reportCondition->condition }}</span>
                            @endif

                            @if (!$loop->last)
                                ,
                            @endif
                        @endforeach
                        )
                    </td>
                    <td width="40%" style="max-width:150px;word-wrap: break-word">
                        {{ $upkeep_schedule_area_report->remark ?? '-' }}</td>
                    <td align="center" width="40%">
                        @foreach ($upkeep_schedule_area_report->upkeepScheduleAreaReportImages as $row)
                            @if (isset($row->photo) && $row->photo->name && $row->photo->extension && $row->photo->location)
                                @php($photo_path = 'app/public/' . $row->photo->location . '/' . $row->photo->name . '.' . $row->photo->extension)
                                <img src="{{ storage_path($photo_path) }}" width='100px' />
                            @else
                                <img src="{{ public_path('img/no_picture.png') }}" width='100px' />
                            @endif
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</body>

</html>
