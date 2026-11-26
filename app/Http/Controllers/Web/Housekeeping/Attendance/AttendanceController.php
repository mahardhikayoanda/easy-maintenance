<?php

namespace App\Http\Controllers\Web\Housekeeping\Attendance;

use App\Exports\HSKAttendanceReport;
use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function index()
    {
        if (have_permission('housekeeping_attendance_report_view')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/housekeeping/attendance','name'=>'Housekeeping Attendance Report']
            ];

            $housekeeping_filter = app('GetUser')->execute([
                'role_id_in' => [8]
            ]);

            $site_filter = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('housekeeping.attendance.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'housekeeping_filter' => $housekeeping_filter['data'],
                'site_filters' => $site_filter['data'],
                'months' => DateTime::getArrayOfMonths()
            ]);
        }
        return view('errors.403');
    }

    public function detail($attendance_uuid)
    {
        if (have_permission('housekeeping_attendance_report_detail')) {
            return app('GetHSKAttendanceService')->execute([
                'attendance_uuid' => $attendance_uuid,
                'with' => ['housekeeping.photo']
            ])['data'];
        }
        return response()->json([
            'success' => false
        ], 403);
    }

    public function grid(Request $request)
    {
        if (have_permission('housekeeping_attendance_report_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'site_uuid' => $request->site_uuid,
                'attendance_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->attendance_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ]),
                'housekeeping_uuid' => $request->housekeeping_uuid,
                'with' => ['housekeeping'],
                'with_site' => true
            ]);

            $attendance = app('GetHSKAttendanceReportService')->execute($request->all());

            return datatables($attendance['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $attendance['pagination']['total_data'],
                "recordsFiltered" => $attendance['pagination']['total_data'],
                ])
                ->rawColumns(['action'])
                ->addColumn('action', function ($row) {
                    $action = [];
                    (have_permission('housekeeping_attendance_report_detail')) ? array_push($action, "<button value='".$row->uuid."' class='attendance-detail dropdown-item'>Detail</button>") : null;
                    return generate_action_button($action);
                })
                ->toJson();
        }

        return response()->json([
            'success' => false
        ], 403);
    }

    public function downloadAttendanceReportExcel(Request $req)
    {
        if (have_permission('housekeeping_attendance_report_download')) {
            $attendance_date_range = DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $req->filter_type,
                'day_filter' => $req->attendance_date_range,
                'month_filter' => $req->month,
                'year_filter' => $req->year,
            ]);
            $date_range = explode(' to ', $attendance_date_range);
            $date_2 = $date_range[1] ?? $date_range[0];
            $dates = DateTime::arrayOfDateRange(
                Carbon::parse((int)$date_range[0])->addHours(7)->format('Y-m-d'),
                Carbon::parse((int)$date_2)->addHours(31)->format('Y-m-d')
            );
            
            $users = User::whereHas('userRole', function ($q) {
                $q->where('role_id', 8);
            })->where('deleted_at', null);

            if (isset($req->housekeeping_uuid)) {
                $users->where('uuid', $req->housekeeping_uuid);
            }

            $users = $users->get();
            
            // Fetch all attendance data in bulk for better performance
            $housekeeping_ids = $users->pluck('id')->toArray();
            $bulkAttendance = [];
            
            if (!empty($housekeeping_ids)) {
                $bulkAttendance = app('GetBulkHSKAttendanceForReportService')->execute([
                    'housekeeping_ids' => $housekeeping_ids,
                    'start' => $date_range[0],
                    'end' => $date_2
                ])['data'];
            }

            return Excel::download(new HSKAttendanceReport([
                'date_range' => $date_range,
                'dates' => $dates,
                'users' => $users,
                'bulk_attendance' => $bulkAttendance
            ]), 'housekeeping_attendance_report.xlsx');
        }
        
        return response()->json([
            'success' => false
        ], 403);
    }
}

