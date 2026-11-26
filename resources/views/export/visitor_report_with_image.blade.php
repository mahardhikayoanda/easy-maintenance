<table>
    <tr>
    <td align="left" valign=middle><b><font color="#000000"><br></font></b></td>
    <td align="left" valign=middle><b><font color="#000000"><br></font></b></td>
    </tr>
    <tr>
    <td align="left" valign=middle><b><font color="#000000">Date</font></b></td>
    <td align="left" valign=middle><font color="#000000">: {{ $date_filter }}</font></td>
    </tr>
    <tr>
    <td align="left" valign=middle><b><font color="#000000">Site</font></b></td>
    <td align="left" valign=middle><font color="#000000">: {{ $site_filter_name }}</font></td>
    </tr>
    <tr>
    <td align="left" valign=middle><b><font color="#000000">Status</font></b></td>
    <td align="left" valign=middle><font color="#000000">: {{ $visitor_status_filter_name }}</font></td>
    </tr>
    <tr>
    <td align="left" valign=middle><b><font color="#000000"><br></font></b></td>
    <td align="left" valign=middle><b><font color="#000000"><br></font></b></td>
    </tr>
    <tr>
      <th align="left" valign=middle><b><font color="#000000">Date</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Site</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Guest Infromation</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Meeting Detail</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Check-in Details</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Check-out Details</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Status</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Guest Identity</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Check In Photo</font></b></th>
        <th align="left" valign=middle><b><font color="#000000">Check Out Photo</font></b></th>
    </tr>
    @foreach ($visitor as $item)
        <tr>
            <td align="left" valign=middle><font color="#000000">{{ $item['visit_date'] }}</font></td>
            <td align="left" valign=middle><font color="#000000">{{ $item['site_name'] }}</font></td>
            <td align="left" valign=middle><font color="#000000">{!! nl2br(e($item['guest_information'])) !!}</font></td>
            <td align="left" valign=middle><font color="#000000">{!! nl2br(e($item['meeting_detail'])) !!}</font></td>
            <td align="left" valign=middle><font color="#000000">{!! nl2br(e($item['check_in_details'])) !!}</font></td>
            <td align="left" valign=middle><font color="#000000">{!! nl2br(e($item['check_out_details'])) !!}</font></td>
            <td align="middle" valign=middle><font color="#000000">{!! $item['status'] !!}</font></td>
            
            <td align="left" valign=middle><font color="#000000"><br></font></td>
            <td align="left" valign=middle><font color="#000000"><br></font></td>
            <td align="left" valign=middle><font color="#000000"><br></font></td>
            </tr>
    @endforeach
</table>