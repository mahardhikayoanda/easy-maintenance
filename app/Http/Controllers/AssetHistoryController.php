<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AssetHistoryController extends Controller
{
    public function index (Request $request, $site_asset_uuid) {
        if (have_permission('aset_view')) {

             $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $site_asset_uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => "/asset",'name'=>'Asset'],
                ['link' => "/asset/$site_asset_uuid/history",'name'=>'History']
            ];

            $maintenance_type_filter = app('GetMaintenanceType')->execute([]);

            return view('asset.history.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_asset' => $asset['data'],
                'maintenance_type_filter' => $maintenance_type_filter['data']
            ]);
        }
        return view('errors.403');
    }

    public function grid (Request $request, $site_asset_uuid) {
        if (have_permission('aset_view')) {

            if (have_permission('jadwal_maintenance_view')) {
                $request->merge([
                    'per_page' => $request->length,
                    'page' => $request->start/$request->length + 1,
                    'with_pagination' => true,
                    'search_param' => $request->search['value'],
                    'sort_by' => 'created_at',
                    'sort_type' => 'desc',
                    'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                    'null_datetime' => true,
                    'site_asset_uuid' => $site_asset_uuid
                ]);


                 $data = app('GetMaintenanceSchedule')->execute($request->all());

                return datatables($data['data'])->skipPaging()
                ->with([
                    "recordsTotal"    => $data['pagination']['total_data'],
                    "recordsFiltered" => $data['pagination']['total_data'],
                    ])
                ->rawColumns(['action','assets','technicians','maintenance_status'])
                ->addColumn('action', function ($row) {
                    $action = [];
                    (have_permission('jadwal_maintenance_view_maintenance_asset_detail') and in_array($row->status,[2,5])) ? array_push($action, "<a href='".route('maintenance-asset-detail', [$row->uuid, $row->maintenanceAsset[0]->uuid])."' target='_blank' class='edit dropdown-item'>Detail</a>") : '';
                    return generate_action_button($action);
                })
                ->addColumn('is_date_passed_by', function ($row) {
                    return (Carbon::parse($row->datetime)->addDay(1) < now() and $row->status == 2) ? 1 : 0;
                })
                ->addColumn('assets', function ($row) {
                    $string = '';
                    if (( $count = $row->maintenanceAsset->count() ) > 6) {
                        $string = $count . ' asset';
                    } else {
                        foreach ($row->maintenanceAsset as $dt) {
                            $string .= '- ' . $dt->siteAsset->name ."<br>";
                        }
                    }
                    return $string;
                })
                ->addColumn('technicians', function ($row) {
                    // $string = '';
                    // if (( $count = $row->technicianWhoInChargeOfMaintenance->count() ) > 6) {
                    //     $string = $count . ' teknisi';
                    // } else {
                    //     foreach ($row->technicianWhoInChargeOfMaintenance as $dt) {
                    //         $string .= '- ' . $dt->technician->name ."<br>";
                    //     }
                    // }
                    $string = $row->maintenanceAsset[0]->technician->name ?? null;
                    return $string;

                })
                ->addColumn('manager', function ($row) {
                    if (isset($row->manager)) {
                        return $row->manager->name;
                    }
                    return User::find($row->created_by)->name;

                })
                ->editColumn('maintenance_status', function ($row) {
                    return "<div class='well'><b>".$row->maintenance_status."</b></div>";
                })
                ->toJson();
            }
            return response()->json([
                'success' => false
            ],403);
            }

            return response()->json([
                'success' => false
            ],403);
    }
}
