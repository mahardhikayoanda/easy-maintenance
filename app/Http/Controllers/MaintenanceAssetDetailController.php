<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\MaintenanceAssetExport;
use App\Http\Requests\Api\MaintenanceAsset\ApproveOrRejectMaintenanceAssetRequest;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;


class MaintenanceAssetDetailController extends Controller
{
    public function index ($maintenance_schedule_uuid,$maintenance_asset_uuid = null) {

        if (have_permission('jadwal_maintenance_view_maintenance_asset_detail')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-schedule','name'=>'Maintenance Schedule'],
                ['link' => "/maintenance-schedule/$maintenance_schedule_uuid/maintenance-asset-detail",'name'=>'Maintenance Asset Detail']
            ];

            $maintenance_schedule = app('GetMaintenanceSchedule')->execute([
                'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($maintenance_schedule['data']) or
            $maintenance_schedule['data'] == null or
            !in_array($maintenance_schedule['data']->status,[2,5]) ) {
                return view('errors.404');
            }

            if ($maintenance_asset_uuid != null) {
                $maintenance_asset = app('GetMaintenanceAsset')->execute([
                    'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
                    'maintenance_asset_uuid' => $maintenance_asset_uuid,
                    'site_id_in' => auth()->user()->arrayOfSiteAccess()
                ]);
                if (empty($maintenance_asset['data']) or
                $maintenance_asset['data'] == null or
                !in_array($maintenance_asset['data']->maintenance_asset_status_id,[2,5]) ) {
                    return view('errors.404');
                }
            }

            return view('maintenance_schedule.maintenance_asset_detail.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'maintenance_asset_uuid' => $maintenance_asset_uuid,
                'maintenance_schedule' => $maintenance_schedule['data'],
                'maintenance_asset' => $maintenance_asset['data'] ?? null
            ]);

        }
        return view('errors.403');

    }

    public function downloadPDF ($maintenance_schedule_uuid,$maintenance_asset_uuid, Request $req) {
        $req->merge([
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
            'maintenance_asset_uuid' => $maintenance_asset_uuid,
        ]);

        $data = app('GetMaintenanceAsset')->execute($req->all());

        $qr_image = app('GenerateQrImage')->execute([
            'site_asset_uuid' => $data['data']->siteAsset->uuid
        ]);

        $asset_name = $data['data']->siteAsset->name;

        // return view('pdf.maintenance_schedule.daily_site_report', ['data' => $data['data']]);
        $pdf = PDF::loadView('pdf.maintenance_asset.maintenance_asset_report', [
            'data' => $data['data'],
            'qr_image' => $qr_image['data']
        ]
        );
        return $pdf->stream("maintenance-$asset_name-report-$req->maintenance_date_range.pdf");
    }

    public function downloadExcel ($maintenance_schedule_uuid,$maintenance_asset_uuid, Request $req) {
        $req->merge([
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
            'maintenance_asset_uuid' => $maintenance_asset_uuid,
        ]);

        $data = app('GetMaintenanceAsset')->execute($req->all());
            $qr_image = app('GenerateQrImage')->execute([
                'site_asset_uuid' => $data['data']->siteAsset->uuid
            ]);

            $asset_name = $data['data']->siteAsset->name;
            return Excel::download(new MaintenanceAssetExport ([
                'data' => $data['data'],
                'qr_image' => $qr_image['data']
            ]), $asset_name.'_daily_site_report.xlsx');
    }

    // // public function approveOrRejectMaintenanceAssetForm (Request $req,$maintenance_schedule_uuid,$maintenance_asset_uuid) {

    // //     if (have_permission('jadwal_maintenance_approve_or_reject')) {
    // //         $breadcrumb = [
    // //             ['link' => '/','name'=>'Dashboard'],
    // //             ['link' => '/maintenance-schedule','name'=>'Maintenance Schedule'],
    // //             ['link' => "/maintenance-schedule/$maintenance_schedule_uuid/maintenance-asset-detail",'name'=>'Maintenance Asset Detail']
    // //         ];

    // //         $maintenance_schedule = app('GetMaintenanceSchedule')->execute([
    // //             'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
    // //             'site_id_in' => auth()->user()->arrayOfSiteAccess()
    // //         ]);

    // //         if (empty($maintenance_schedule['data']) or
    // //         $maintenance_schedule['data'] == null or
    // //         !in_array($maintenance_schedule['data']->status,[3]) ) {
    // //             return view('errors.404');
    // //         }

    // //         if ($maintenance_asset_uuid != null) {
    // //             $maintenance_asset = app('GetMaintenanceAsset')->execute([
    // //                 'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
    // //                 'maintenance_asset_uuid' => $maintenance_asset_uuid,
    // //                 'site_id_in' => auth()->user()->arrayOfSiteAccess()
    // //             ]);
    // //             if (empty($maintenance_asset['data']) or
    // //             $maintenance_asset['data'] == null or
    // //             !in_array($maintenance_asset['data']->maintenance_asset_status_id,[3]) ) {
    // //                 return view('errors.404');
    // //             }
    // //         }
    // //         return view('maintenance_schedule.maintenance_asset_detail.approval', [
    // //             'breadcrumb' => breadcrumb($breadcrumb),
    // //             'maintenance_asset_uuid' => $maintenance_asset_uuid,
    // //             'maintenance_schedule' => $maintenance_schedule['data'],
    // //             'maintenance_asset' => $maintenance_asset['data'] ?? null
    // //         ]);

    // //     }
    // //     return view('errors.403');

    // }

    public function approveOrRejectMaintenanceAsset (Request $request,$maintenance_schedule_uuid,$maintenance_asset_uuid) {
        if (have_permission('jadwal_maintenance_approve_or_reject')) {
            $request->merge([
                'manager_uuid' => auth()->user()->uuid,
                'approved_by' => auth()->user()->id,
                'rejected_by' => auth()->user()->id,
                'maintenance_asset_uuid' => $maintenance_asset_uuid
            ]);

            $result = app('ApproveOrRejectMaintenanceAsset')->execute($request->all());

             $alert = (isset($result['error'])) ? 'danger' : 'success';
           if ($result['error'] != null) {
                 if ($result['response_code'] == 422) {
                     $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                     throw $error;
                 } else {
                     return redirect()->back()->withInput()->with( $alert , $result['message'] );
                 }
             }
             return redirect('/maintenance-schedule')->with( $alert ,$result['message'] );
         }
         return view('errors.403');
    }

    public function multipleApproveMaintenanceAsset (Request $request, $maintenance_schedule_uuid) {
        if (!have_permission('jadwal_maintenance_approve_or_reject')) {
            return view("errors.403");
        }

        $request->merge([
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
        ]);

        $result = app('MultipleApproveMaintenanceAsset')->execute($request->all());

        $alert = (isset($result['error'])) ? 'danger' : 'success';
        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            }
            return response()->json([
                'error' => true,
                'message' => $result['message'],
            ], $result['response_code']);
        } else {
            return response()->json([
                'error' => false,
                'message' => $result['message']
            ], 200);
        }
    }

    public function rejectMultiple (Request $request, $maintenance_schedule_uuid) {
        if (!have_permission('jadwal_maintenance_approve_or_reject')) {
            return view("errors.403");
        }

        $request->merge([
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
        ]);

        $result = app('MultipleRejectMaintenanceAsset')->execute($request->all());

        $alert = (isset($result['error'])) ? 'danger' : 'success';
        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            }
            return response()->json([
                'error' => true,
                'message' => $result['message'],
            ], $result['response_code']);
        } else {
            return response()->json([
                'error' => false,
                'message' => $result['message']
            ], 200);
        }
    }

    public function listMaintenanceAssetHistory (Request $req, $maintenance_schedule_uuid) {
        if (!have_permission('jadwal_maintenance_view_maintenance_asset_detail')) {
            return view('errors.403');
        }

        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/maintenance-schedule','name'=>'Maintenance Schedule'],
            ['link' => "/maintenance-schedule/$maintenance_schedule_uuid/maintenance-asset-detail",'name'=>'Maintenance Asset Detail']
        ];

        $req->merge([
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
        ]);

        $maintenance_schedule = app('GetMaintenanceSchedule')->execute([
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        return view('maintenance_schedule.maintenance_asset_detail.list', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'maintenance_schedule' => $maintenance_schedule['data'],
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid
        ]);
    }

    public function grid (Request $req, $maintenance_schedule_uuid) {
        if (!have_permission('jadwal_maintenance_view_maintenance_asset_detail')) {
            return view('errors.403');
        }

        $req->merge([
            'per_page' => $req->length,
            'page' => $req->start/$req->length + 1,
            'with_pagination' => true,
            'search_param' => $req->search['value'],
            'sort_by' => 'created_at',
            'sort_type' => 'desc',
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'null_datetime' => true,
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
        ]);

        $data = app('GetMaintenanceAsset')->execute($req->all());

        return datatables($data['data'])->skipPaging()
        ->with([
            "recordsTotal"    => $data['pagination']['total_data'],
            "recordsFiltered" => $data['pagination']['total_data'],
        ])
        ->rawColumns(['action','maintenance_asset_status','start_at'])
        ->addColumn('action', function ($row) {
            $action = [];
            // if (have_permission('jadwal_maintenance_approve_or_reject')) {
            //     if (in_array($row->maintenance_asset_status_id,[3])) {
            //         array_push($action, "<a href='".route('maintenance-schedule.approve-or-reject-form', [$row->maintenanceSchedule->uuid, $row->uuid])."' target='_blank' class='dropdown-item'>Approval</a>");
            //     }
            // }
            if (have_permission('jadwal_maintenance_view_maintenance_asset_detail')) {
                if (in_array($row->maintenance_asset_status_id,[2,5])) {
                    array_push($action, "<a href='".route('maintenance-asset-detail', [$row->maintenanceSchedule->uuid, $row->uuid])."' class='edit dropdown-item'>Detail</a>");
                }
            }
            return generate_action_button($action);
        })
        ->addColumn('maintenance_asset_status', function ($row) {
            return "<div class='well'><b>".$row->maintenanceAssetStatus->name."</b></div>";
        })->toJson();
    }
    
    public function list (Request $req, $maintenance_schedule_uuid) {
        if (!have_permission('jadwal_maintenance_approve_or_reject')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $req->merge([
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'with_pagination' => true,
        ]);

        $data = app('GetMaintenanceAsset')->execute($req->all());

        return response()->json([
            'success' => true,
            'data' => $data['data'],
            'message' => $data['message'],
        ], 200);
    }
}
