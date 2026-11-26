
<table cellspacing="0" border="0">
    <colgroup span="3" width="124"></colgroup>
    <colgroup width="50"></colgroup>
    <colgroup span="2" width="124"></colgroup>
    <colgroup width="50"></colgroup>
    <colgroup width="124"></colgroup>
    <tr>
        <td rowspan=3 height="45" align="center" valign=middle><b><font color="#000000"><br></font></b></td>
        <td colspan=7 rowspan=3 align="left" valign=middle><b><font size=5 color="#000000">E Maintenance Report</font><br><small style="font-weight:400">(Supported by easy maintenance)</small></b></td>
    </tr>
    <tr>
    </tr>
    <tr>
    </tr>
    <tr>
        <td height="20" align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
    </tr>
    <tr>
        <td height="20" align="left" valign=middle><font color="#000000">Site</font></td>
        <td align="left" valign=middle><font color="#000000">{{ $data->patrolSchedule->site->name }}</font></td>
        <td align="left" valign=middle><font color="#000000"></font></td>
        <td align="left" valign=middle><font color="#000000">Ordered By</font></td>
        <td align="left" valign=middle><font color="#000000">{{ $data->patrolSchedule->createdBy->name }}</font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td rowspan=4 align="center" valign=middle><font color="#000000"></font></td>
    </tr>
    <tr>
        <td height="20" align="left" valign=middle><font color="#000000">Area Name</font></td>
        <td align="left" valign=middle><font color="#000000">{{ $data->area->name }}</font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000">Approved By</font></td>
        <td align="left" valign=middle><font color="#000000">{{ ($data->approved_by < 0) ? 'Auto Approve' : (isset($data->approvedBy) ? $data->approvedBy->name : '-') }}</font></td>
        @if ($data->approved_by !== null)
        <td align="left" valign=middle><font color="#000000"></font></td>
        @else
        <td align="left" valign=middle><font color="#000000">-</font></td>
        @endif
        <td align="left" valign=middle><font color="#000000"><br></font></td>
    </tr>
    <tr>
        <td height="20" align="left" valign=middle><font color="#000000">Service Type</font></td>
        <td align="left" valign=middle><font color="#000000">{{ ($data->patrolSchedule->patrol_type_id == 1) ? "Schedule" : "Complaint" }}</font></td>
        <td align="left" valign=middle><font color="#000000"></font></td>
        <td align="left" valign=middle><font color="#000000">Start</font></td>
        <td align="left" valign=middle><font color="#000000">{{ Carbon\Carbon::parse($data->start_at)->addHours(7)->format('d F Y, H:i:s') }}</font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
    </tr>
    <tr>
        <td height="20" align="left" valign=middle><font color="#000000">Security</font></td>
        <td align="left" valign=middle><font color="#000000">{{ $data->securityOnAreaPatrol->pluck('security.name')->implode(', ') }}</font></td>
        <td align="left" valign=middle><font color="#000000"></font></td>
        <td align="left" valign=middle><font color="#000000">Finish</font></td>
        <td align="left" valign=middle><font color="#000000">{{ Carbon\Carbon::parse($data->finish_at)->addHours(7)->format('d F Y, H:i:s') }}</font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
    </tr>
    <tr>
        <td height="20" align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
        <td align="left" valign=middle><font color="#000000"><br></font></td>
    </tr>
    <tr>
        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" colspan=2 height="20" align="center" valign=middle><font color="#000000">Check item</font></td>
        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" colspan=3 align="center" valign=middle><font color="#000000">Remark</font></td>
        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" colspan=3 align="center" valign=middle><font color="#000000">Photo</font></td>
    </tr>
    @foreach ($data->patrolScheduleAreaReports as $patrol_schedule_area_report)
    <tr>
        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" colspan=2 height="110" align="left" valign=middle>
            {{ $patrol_schedule_area_report->title }}<br>
            @foreach ($patrol_schedule_area_report->patrolReportConditions as $reportCondition)
                @if ($reportCondition->is_checked)
                    <strong>{{ $reportCondition->condition }}</strong>
                @else
                    <span style="color: gray;">{{ $reportCondition->condition }}</span>
                @endif

                @if (!$loop->last)
                    , 
                @endif
            @endforeach
        </td>
        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000;word-wrap: break-word" colspan=3 align="center" valign=middle><font color="#000000">{{ $patrol_schedule_area_report->remark ?? '-' }}</font></td>
        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000" colspan=3 height="110" align="left" valign=middle></td>
    </tr>
    @endforeach
</table>
