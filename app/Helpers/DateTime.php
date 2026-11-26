<?php

namespace App\Helpers;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime as DT;

class DateTime
{
    public static function getDayNames($dayOfWeek)
    {
        $dayNames = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");

        return $dayNames[$dayOfWeek];
    }

    public static function getDateTime()
    {
        return Carbon::now()->format('Y-m-d H:i:s');
    }

    public static function getDateTimeInt()
    {
        return strtotime(Carbon::now()->format('Y-m-d H:i:s'));
    }

    public static function dayName () {
        return [
            "Monday" => "Senin",
            "Tuesday" => "Selasa",
            "Wednesday" => "Rabu",
            "Thursday" => "Kamis",
            "Friday" => "Jumat",
            "Saturday" => "Sabtu",
            "Sunday" => "Minggu"
        ];
    }

    public static function getArrayOfMonths()
    {
        return [
            '1' => 'Januari',
            '2' => 'Februari',
            '3' => 'Maret',
            '4' => 'April',
            '5' => 'Mei',
            '6' => 'Juni',
            '7' => 'July',
            '8' => 'Agustus',
            '9' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];
    }

    public static function addTwoTimes($time1 = "00:00:00", $time2 = "00:00:00"){
        $time2_arr = [];
        $time1 = $time1;
        $time2_arr = explode(":", $time2);
        //Hour
        if(isset($time2_arr[0]) && $time2_arr[0] != ""){
            $time1 = $time1." +".$time2_arr[0]." hours";
            $time1 = date("H:i:s", strtotime($time1));
        }
        //Minutes
        if(isset($time2_arr[1]) && $time2_arr[1] != ""){
            $time1 = $time1." +".$time2_arr[1]." minutes";
            $time1 = date("H:i:s", strtotime($time1));
        }
        //Seconds
        if(isset($time2_arr[2]) && $time2_arr[2] != ""){
            $time1 = $time1." +".$time2_arr[2]." seconds";
            $time1 = date("H:i:s", strtotime($time1));
        }

        return date("H:i", strtotime($time1));
    }


    public static function arrayOfDateRange ($start,$end){
        return new DatePeriod(
            new DT($start),
            new DateInterval('P1D'),
            new DT($end)
       );
    }

    public static function getDateRangeByMonth($month, $year, $date_format = 'int')
    {
        if ($date_format == 'int') {
            $start_date = strtotime(date(Carbon::parse("1-" . $month . '-' . $year . " 00:00:00")->format('Y-m-d')));
            $end_date = strtotime(date(Carbon::parse("1-" . $month . '-' . $year . " 23:59:59")->endOfMonth()->format('Y-m-d')));
        } else {
            $start_date = Carbon::parse("1-" . $month . '-' . $year . " 00:00:00")->format($date_format);
            $end_date = Carbon::parse("1-" . $month . '-' . $year . " 23:59:59")->endOfMonth()->format($date_format);
        }
        return [
            'start_date' => $start_date,
            'end_date' => $end_date
        ];
    }

    public static function getArrayOfYearRange($year_start, $year_end)
    {
        $year = [];
        $index = 0;
        for ($i = $year_start; $i <= $year_end; $i++) {
            $year[$index] = $i;
            $index++;
        }
        return $year;
    }

    public static function formatDateTime($dateTime)
    {
        return Carbon::parse($dateTime)->format('Y-m-d H:i:s');
    }

    public static function formatDate($date, $format = 'Y-m-d') {
        return Carbon::parse($date)->format($format);
    }


    public static function responseTime()
    {
        $diff = microtime(true) - session()->get('initTime');
        session()->forget('initTime');
        $sec = intval($diff);
        $micro = $diff - $sec;
        return round($micro * 1000, 4) . " ms";
    }

    //deprecated
    public static function transformToUnixStartTime ($datetime) {
        $datetime = Carbon::parse((int)$datetime)->format('Y-m-d');
        return Carbon::parse($datetime. " 00:00:00")->format('U');
    }

    //day month year filter epoch adjusment
    public static function dayMonthYearFilterEpochAdjustment ($dto) {

        $timezone_hour = 7;

        $filter_type = $dto['filter_type'];
        $result = $day_filter = $dto['day_filter'];
        $month_filter = $dto['month_filter'];
        $year_filter = $dto['year_filter'];

        if ($filter_type != 'day') {
            if ($filter_type != 'month') {
                $result = Carbon::parse($dto['year_filter']. '-01-01')->subHours($timezone_hour)->format('U') . ' to ' . Carbon::parse($dto['year_filter']. '-12-31')->subHours($timezone_hour)->format('U') ;
            } else {
                $result = Carbon::parse($dto['year_filter']. '-'.$dto['month_filter'].'-01')->subHours($timezone_hour)->format('U') . ' to ' . Carbon::parse($dto['year_filter']. '-'.$dto['month_filter'].'-01')->lastOfMonth()->subHours($timezone_hour)->format('U') ;
            }
        }
        return $result;
    }
}
