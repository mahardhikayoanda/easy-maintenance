<?php

namespace App\Http\Controllers\Web\Housekeeping\Site;

use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Models\Housekeeping\Upkeep\UpkeepType;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Carbon\Carbon;

class HousekeepingPerformanceController extends Controller
{
    public function index($housekeeping_uuid)
    {
        if (have_permission('user_view')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/user', 'name' => 'User'],
                ['link' => "/housekeeping/site/housekeeping-performance/$housekeeping_uuid", 'name' => 'Housekeeping Performance']
            ];

            $housekeeping_performance = app('GetHousekeepingPerformanceService')->execute([
                'housekeeping_uuid' => $housekeeping_uuid
            ]);

            $housekeeping = app('GetUser')->execute([
                'user_uuid' => $housekeeping_uuid
            ]);

            // Load siteHousekeepings relationship
            if ($housekeeping['data']) {
                $housekeeping['data']->load('siteHousekeepings.site');
            }

            return view('housekeeping.site.housekeeping_performance.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'housekeeping_performance' => $housekeeping_performance['data'],
                'housekeeping' => $housekeeping['data'],
                'months' => DateTime::getArrayOfMonths()
            ]);
        }
        return view('errors.403');
    }

    public function downloadPDF(Request $request, $housekeeping_uuid)
    {
        if (have_permission('user_view')) {
            $housekeeping = app('GetUser')->execute([
                'user_uuid' => $housekeeping_uuid
            ])['data'];

            $epoch_date = DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $request->filter_type,
                'day_filter' => $request->upkeep_date_range,
                'month_filter' => $request->month,
                'year_filter' => $request->year,
            ]);

            $housekeeping_performance = app('GetHousekeepingPerformanceService')->execute([
                'housekeeping_uuid' => $housekeeping_uuid,
                'upkeep_date_range' => $epoch_date
            ])['data'];

            $date = explode(' to ', $epoch_date);

            $report_data = [
                'housekeeping' => $housekeeping,
                'date_range' => [
                    'start' => Carbon::parse((int) $date[0])->addHours(7)->format('d-m-Y'),
                    'end' => Carbon::parse((int) ($date[1] ?? $date[0]))->addHours(7)->format('d-m-Y'),
                ],
                'finished_task' => [
                    'schedule' => $housekeeping_performance['schedule']['finished_task'],
                    'complaint' => $housekeeping_performance['complaint']['finished_task']
                ],
                'total_task' => [
                    'schedule' => $housekeeping_performance['schedule']['total_task'],
                    'complaint' => $housekeeping_performance['complaint']['total_task']
                ],
                'ontime_rate' => $housekeeping_performance['schedule']['ontime_schedule_rate'],
                'avg_duration' => $housekeeping_performance['schedule']['average_schedule_duration'],
                'upkeep_schedule' => app('GetUpkeepScheduleService')->execute([
                    'with_pagination' => false,
                    'sort_by' => 'created_at',
                    'sort_type' => 'asc',
                    'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                    'assigned_housekeeping_uuid' => $housekeeping_uuid,
                    'upkeep_type_uuid' => UpkeepType::find(1)->uuid ?? null,
                    'upkeep_date_range' => $epoch_date,
                    'with' => ['upkeepTitle', 'upkeepScheduleAreas']
                ])['data'] ?? collect(),
                'upkeep_complaint' => app('GetUpkeepScheduleService')->execute([
                    'with_pagination' => false,
                    'sort_by' => 'created_at',
                    'sort_type' => 'asc',
                    'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                    'assigned_housekeeping_uuid' => $housekeeping_uuid,
                    'upkeep_type_uuid' => UpkeepType::find(2)->uuid ?? null,
                    'upkeep_date_range' => $epoch_date,
                    'with' => ['upkeepTitle', 'upkeepScheduleAreas']
                ])['data'] ?? collect()
            ];

            $pdf = PDF::loadView('pdf.housekeeping.housekeeping_performance_report', [
                'data' => $report_data
            ]);
            
            return $pdf->download($housekeeping->name . "-housekeeping-performance.pdf");
        }
        return view('errors.403');
    }

    public function housekeepingPerformanceStatistic(Request $request, $housekeeping_uuid)
    {
        if (have_permission('user_view')) {
            $housekeeping_performance = app('GetHousekeepingPerformanceService')->execute([
                'housekeeping_uuid' => $housekeeping_uuid,
                'upkeep_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->upkeep_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ])
            ])['data'];

            return response()->json([
                'success' => true,
                'data' => $housekeeping_performance
            ]);
        }
        
        return response()->json([
            'success' => false,
            'data' => []
        ], 403);
    }
}

