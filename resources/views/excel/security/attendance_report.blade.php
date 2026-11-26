<table cellspacing="0" border="0">
    <tr>
        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
            rowspan=3 align="center" valign=middle><b>
                <font face="Arial Narrow" color="#000000">NO</font>
            </b></td>
        <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
            rowspan=3 align="center" valign=middle><b>
                <font face="Arial Narrow" color="#000000">NAMA</font>
            </b></td>
        <?php $count_dates = 0; ?>
        @foreach ($dates as $date)
            <?php $count_dates++; ?>
            <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                colspan=4 align="center" valign=middle><b>
                    <font face="Arial Narrow" color="#000000">{{ App\Helpers\DateTime::dayName()[$date->format('l')] }}
                    </font>
                </b></td>
        @endforeach
    </tr>
    <tr>

        @foreach ($dates as $date)
            <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                colspan=4 align="center" valign=bottom sdval="44953" sdnum="1033;0;[$-F800]DDDD\, MMMM DD\, YYYY"><b>
                    <font face="Arial Narrow" color="#000000">{{ $date->format('F d, Y') }}</font>
                </b>
            </td>
        @endforeach
    </tr>
    <tr>
        @foreach ($dates as $date)
            <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                align="center" valign=middle><b>
                    <font face="Arial Narrow" color="#000000">IN</font>
                </b></td>
            <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                align="center" valign=middle><b>
                    <font face="Arial Narrow" color="#000000">LOCATION</font>
                </b></td>
            <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                align="center" valign=middle><b>
                    <font face="Arial Narrow" color="#000000">OUT</font>
                </b></td>
            {{-- <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                align="center" valign=middle><b>
                    <font face="Arial Narrow" color="#000000">LOCATION OUT</font>
                </b></td> --}}
            <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                align="center" valign=middle><b>
                    <font face="Arial Narrow" color="#000000">DURASI</font>
                </b></td>
        @endforeach
    </tr>
    @foreach ($users as $index => $user)
        <?php
        // Use pre-fetched bulk attendance data instead of individual service calls
        $user_attendance = collect($bulk_attendance[$user->id] ?? []);
        $max_count_detail = 1;
        foreach ($user_attendance as $attendance) {
            $max_count_detail = ($count = count($attendance->attendance_detail)) > $max_count_detail ? $count : $max_count_detail;
        }
        $max_count_detail = max(1, $max_count_detail);
        ?>
        <tr>
            <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                rowspan={{ $max_count_detail }} align="center" valign=middle sdval="1" sdnum="1033;"><b>
                    <font face="Arial Narrow" color="#000000">{{ $index + 1 }} </font>
                </b></td>
            <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                rowspan={{ $max_count_detail }} align="center" valign=middle>
                <font face="Arial Narrow" color="#000000">{{ $user->name }}</font>
            </td>
            @foreach ($dates as $date)
                <?php
                $user_detail_attendance = $user_attendance->where('date', $date->format('Y-m-d'))->flatten();
                $first_attendance_detail = isset($user_detail_attendance[0]->attendance_detail) ? $user_detail_attendance[0]->attendance_detail[0] : null;
                ?>

                <?php
                $start_time = '-';
                $end_time = '-';
                $location_in = '-';
                $location_out = '-';
                if (isset($first_attendance_detail->absent_in)) {
                    $location_in = $first_attendance_detail->current_location_in;
                    $start_time = Carbon\Carbon::parse($first_attendance_detail->absent_in)->addHours(7)->format('H:i');
                    if ($first_attendance_detail->absent_out != null) {
                        $location_out = $first_attendance_detail->current_location_out;
                        $end_time = Carbon\Carbon::parse($first_attendance_detail->absent_out)->addHours(7)->format('H:i');
                    }
                }
                
                ?>

                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle sdval="0.375" sdnum="1033;1033;H:MM">
                    <font face="Arial Narrow" color="#000000">{{ $start_time }}</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle sdval="0.375" sdnum="1033;1033;H:MM">
                    <font face="Arial Narrow" color="#000000" width="50px">{{ $location_in }}</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000"
                    align="center" valign=middle sdval="0.708333333333333" sdnum="1033;1033;H:MM">
                    <font face="Arial Narrow" color="#000000">{{ $end_time }}</font>
                </td>
                {{-- <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign=middle sdval="0.375" sdnum="1033;1033;H:MM">
                    <font face="Arial Narrow" color="#000000" width="50px">{{ $location_out }}</font>
                </td> --}}


                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    rowspan={{ $max_count_detail }} align="center" valign=middle sdval="0.375" sdnum="1033;1033;H:MM">
                    <font face="Arial Narrow" color="#000000">{{ $user_detail_attendance[0]->total_time ?? '00:00' }}
                    </font>
                </td>
            @endforeach
        </tr>

        @for ($i = 1; $i < $max_count_detail; $i++)
            <tr>
                @foreach ($dates as $date)
                    <?php
                    $user_detail_attendance = $user_attendance->where('date', $date->format('Y-m-d'))->flatten();
                    $start_time2 = '-';
                    $end_time2 = '-';
                    $location_in2 = '-';
                    $location_out2 = '-';
                    if (isset($user_detail_attendance[0]) and isset($user_detail_attendance[0]->attendance_detail[$i])) {
                        $attendance_detail = $user_detail_attendance[0]->attendance_detail[$i];
                        $location_in2 = $attendance_detail->current_location_in;
                        $start_time2 = Carbon\Carbon::parse($attendance_detail->absent_in)->addHours(7)->format('H:i');
                        if ($attendance_detail->absent_out != null) {
                            $location_out2 = $attendance_detail->current_location_out;
                            $end_time2 = Carbon\Carbon::parse($attendance_detail->absent_out)->addHours(7)->format('H:i');
                        }
                    }
                    ?>

                    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                        align="center" valign=middle sdval="0.75" sdnum="1033;1033;H:MM">
                        <font face="Arial Narrow" color="#000000">{{ $start_time2 }}</font>
                    </td>
                    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                        align="center" valign=middle sdval="0.75" sdnum="1033;1033;H:MM">
                        <font face="Arial Narrow" color="#000000" width="50px">{{ $location_in2 }}</font>
                    </td>
                    <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000"
                        align="center" valign=middle sdval="0.791666666666667" sdnum="1033;1033;H:MM">
                        <font face="Arial Narrow" color="#000000">{{ $end_time2 }}</font>
                    </td>
                    {{-- <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                        align="center" valign=middle sdval="0.75" sdnum="1033;1033;H:MM">
                        <font face="Arial Narrow" color="#000000" width="50px">{{ $location_out2 }}</font>
                    </td> --}}
                @endforeach
            </tr>
        @endfor

        <tr>
            <td colspan="{{ 3 + $count_dates * 3 }}" style="background-color: grey;height:2px"></td>
        </tr>

    @endforeach

</table>
