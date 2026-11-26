<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceReport;
use App\Helpers\DateTime;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index () {
        if (have_permission('attendance_view')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/attendance-brand','name'=>'Attendance']
            ];

            $technician_filter = app('GetUser')->execute([
                'role_id_in' =>[2]
            ]);

            $site_filter = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('attendance.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'technician_filter' => $technician_filter['data'],
                'site_filters' => $site_filter['data'],
                'months' => DateTime::getArrayOfMonths()
            ]);
        }
        return view('errors.403');
    }

    public function detail ($attendance_uuid) {
        if (have_permission('attendance_view')) {
            return app('GetAttendance')->execute([
                'attendance_uuid' => $attendance_uuid
            ])['data'];
        }
        return view('errors.403');
    }

    public function grid (Request $request) {

        if (have_permission('attendance_view')) {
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
                'with_site' => true
            ]);

            $attendance = app('GetAttendance')->execute($request->all());

            return datatables($attendance['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $attendance['pagination']['total_data'],
                "recordsFiltered" => $attendance['pagination']['total_data'],
                ])
                ->rawColumns(['action'])
                ->addColumn('action', function ($row) {
                    $action = [];
                    (have_permission('attendance_view')) ? array_push($action, "<button value='".$row->uuid."' class='attendance-detail dropdown-item'>Detail</button>" ) : null;
                    return generate_action_button($action);
                })
                ->toJson();
            }

            return response()->json([
                'success' => false
            ],403);
        }

        public function downloadAttendanceReportExcel (Request $req) {
            $attendance_date_range = DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $req->filter_type,
                'day_filter' => $req->attendance_date_range,
                'month_filter' => $req->month,
                'year_filter' => $req->year,
            ]);
            $date_range = explode(' to ', $attendance_date_range);
            $date_2 =$date_range[1] ?? $date_range[0];
            $dates = DateTime::arrayOfDateRange(Carbon::parse((int)$date_range[0])->addHours(7)->format('Y-m-d'),Carbon::parse((int)$date_2)->addHours(31)->format('Y-m-d'));
            $users = User::whereHas('userRole',function ($q) {
                $q->where('role_id',2);
            })->where('deleted_at',null);

            if (isset($req->user_uuid)){
                $users->where('uuid', $req->user_uuid);
            }

            $users = $users->get();
            
            // Fetch all attendance data in bulk for better performance
            $user_ids = $users->pluck('id')->toArray();
            $bulkAttendance = [];
            
            if (!empty($user_ids)) {
                $bulkAttendance = app('GetBulkAttendanceForReportService')->execute([
                    'user_ids' => $user_ids,
                    'start' => $date_range[0],
                    'end' => $date_2
                ])['data'];
            }

            set_time_limit(300);
            return Excel::download(new AttendanceReport([
                'date_range' => $date_range,
                'dates' => $dates,
                'users' => $users,
                'bulk_attendance' => $bulkAttendance
            ]), 'attendance_report.xlsx');
        }
    }
