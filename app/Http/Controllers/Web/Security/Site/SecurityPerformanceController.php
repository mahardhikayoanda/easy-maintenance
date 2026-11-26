<?php

namespace App\Http\Controllers\Web\Security\Site;

use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Models\Security\Patrol\PatrolType;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Carbon\Carbon;

class SecurityPerformanceController extends Controller
{
    public function index($security_uuid)
    {
        if (have_permission('site_security_performance_view')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/user', 'name' => 'User'],
                ['link' => "/security/site/security-performance/$security_uuid", 'name' => 'Security Performance']
            ];

            $security_performance = app('GetSecurityPerformanceService')->execute([
                'security_uuid' => $security_uuid
            ]);

            $security = app('GetUser')->execute([
                'user_uuid' => $security_uuid
            ]);

            // Load siteSecurities relationship
            if ($security['data']) {
                $security['data']->load('siteSecurities.site');
            }

            return view('security.site.security_performance.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'security_performance' => $security_performance['data'],
                'security' => $security['data'],
                'months' => DateTime::getArrayOfMonths()
            ]);
        }
        return view('errors.403');
    }

    public function downloadPDF(Request $request, $security_uuid)
    {
        if (have_permission('site_security_performance_view')) {
            $security = app('GetUser')->execute([
                'user_uuid' => $security_uuid
            ])['data'];

            $epoch_date = DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $request->filter_type,
                'day_filter' => $request->patrol_date_range,
                'month_filter' => $request->month,
                'year_filter' => $request->year,
            ]);

            $security_performance = app('GetSecurityPerformanceService')->execute([
                'security_uuid' => $security_uuid,
                'patrol_date_range' => $epoch_date
            ])['data'];

            $date = explode(' to ', $epoch_date);

            $report_data = [
                'security' => $security,
                'date_range' => [
                    'start' => Carbon::parse((int) $date[0])->addHours(7)->format('d-m-Y'),
                    'end' => Carbon::parse((int) ($date[1] ?? $date[0]))->addHours(7)->format('d-m-Y'),
                ],
                'finished_task' => [
                    'schedule' => $security_performance['schedule']['finished_task'],
                    'complaint' => $security_performance['complaint']['finished_task']
                ],
                'total_task' => [
                    'schedule' => $security_performance['schedule']['total_task'],
                    'complaint' => $security_performance['complaint']['total_task']
                ],
                'ontime_rate' => $security_performance['schedule']['ontime_schedule_rate'],
                'avg_duration' => $security_performance['schedule']['average_schedule_duration'],
                'patrol_schedule' => app('GetPatrolScheduleService')->execute([
                    'with_pagination' => false,
                    'sort_by' => 'created_at',
                    'sort_type' => 'asc',
                    'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                    'assigned_security_uuid' => $security_uuid,
                    'patrol_type_uuid' => PatrolType::find(1)->uuid ?? null,
                    'patrol_date_range' => $epoch_date,
                    'with' => ['patrolTitle', 'patrolScheduleAreas']
                ])['data'] ?? collect(),
                'patrol_complaint' => app('GetPatrolScheduleService')->execute([
                    'with_pagination' => false,
                    'sort_by' => 'created_at',
                    'sort_type' => 'asc',
                    'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                    'assigned_security_uuid' => $security_uuid,
                    'patrol_type_uuid' => PatrolType::find(2)->uuid ?? null,
                    'patrol_date_range' => $epoch_date,
                    'with' => ['patrolTitle', 'patrolScheduleAreas']
                ])['data'] ?? collect()
            ];

            $pdf = PDF::loadView('pdf.security.security_performance_report', [
                'data' => $report_data
            ]);
            
            return $pdf->download($security->name . "-security-performance.pdf");
        }
        return view('errors.403');
    }

    public function securityPerformanceStatistic(Request $request, $security_uuid)
    {
        if (have_permission('site_security_performance_view')) {
            $security_performance = app('GetSecurityPerformanceService')->execute([
                'security_uuid' => $security_uuid,
                'patrol_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->patrol_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ])
            ])['data'];

            return response()->json([
                'success' => true,
                'data' => $security_performance
            ]);
        }
        
        return response()->json([
            'success' => false,
            'data' => []
        ], 403);
    }
}