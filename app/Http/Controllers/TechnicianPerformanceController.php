<?php

namespace App\Http\Controllers;

use App\Helpers\DateTime;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Carbon\Carbon;

class TechnicianPerformanceController extends Controller {

    public function index ($technician_uuid) {
        if (have_permission('user_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/user','name'=>'User'],
                ['link' => "/user/$technician_uuid/performance",'name'=>'Performance']
            ];
            $technician_performance = app('GetTechnicianPerformance')->execute([
                'technician_uuid' => $technician_uuid
            ]);

            $technician = app('GetUser')->execute([
                'user_uuid' => $technician_uuid
            ]);
            return view('user.technician_performance.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'technician_performance' => $technician_performance['data'],
                'technician' => $technician['data'],
                'months' => DateTime::getArrayOfMonths()
            ]);
        }
        return view('errors.403');
    }

    public function downloadPDF (Request $request, $technician_uuid) {
        if (have_permission('user_view')) {
            $technician = app('GetUser')->execute([
                'user_uuid' => $technician_uuid
            ])['data'];
            $technician_performance = app('GetTechnicianPerformance')->execute([
                'technician_uuid' => $technician_uuid,
                'maintenance_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->maintenance_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ])
            ])['data'];

            $epoch_date = DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $request->filter_type,
                'day_filter' => $request->maintenance_date_range,
                'month_filter' => $request->month,
                'year_filter' => $request->year,
            ]);

            $date = explode(' to ', $epoch_date);

            $report_data = [
                'technician' => $technician,
                'date_range' => [
                    'start' => Carbon::parse((int) $date[0])->addHours(7)->format('d-m-Y'),
                    'end' => Carbon::parse((int) ($date[1] ?? $date[0]))->addHours(7)->format('d-m-Y'),
                ],
                'pekerjaan_selesai' => [
                    'terjadwal' => $technician_performance['schedule']['selesai'],
                    'komplain' => $technician_performance['complaint']['selesai']
                ],
                'pekerjaan_tunda' => [
                    'terjadwal' => $technician_performance['schedule']['tunda'],
                    'komplain' => $technician_performance['complaint']['tunda']
                ],
                'pekerjaan_terjadwal' => app('GetMaintenanceSchedule')->execute([
                    'with_pagination' => false,
                    'sort_by' => 'created_at',
                    'sort_type' => 'asc',
                    'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                    'technician_uuid' => $technician_uuid,
                    'maintenance_type_id' => 1,
                    'maintenance_date_range' => $epoch_date
                ])['data'],
                'pekerjaan_komplain' =>app('GetMaintenanceSchedule')->execute([
                    'with_pagination' => false,
                    'sort_by' => 'created_at',
                    'sort_type' => 'asc',
                    'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                    'technician_uuid' => $technician_uuid,
                    'maintenance_type_id' => 2,
                    'maintenance_date_range' => $epoch_date
                ])['data']

            ];
            // return view('pdf.user.technician_performance_report',[
            //     'data' => $report_data
            // ]);
            $pdf = PDF::loadView('pdf.user.technician_performance_report',[
                'data' => $report_data
            ]);
            return $pdf->download($technician->name."-statistic.pdf");
        }
        return view ('errors.403');
    }

    public function technicianPerfomanceStatistic (Request $request,$technician_uuid) {
        if (have_permission('user_view')) {
            $technician_performance = app('GetTechnicianPerformance')->execute([
                'technician_uuid' => $technician_uuid,
                'maintenance_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->maintenance_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ])
            ])['data'];

            return response()->json([
                'success' => true,
                'data' => $technician_performance
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ],403);
    }

}
