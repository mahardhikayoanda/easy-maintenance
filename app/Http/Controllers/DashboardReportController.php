<?php
namespace App\Http\Controllers;

use App\Http\Resources\GetTotalEngineeringImageSizeResource;
use App\Http\Resources\GetTotalHousekeepingImageSizeResource;
use App\Http\Resources\GetTotalSecurityImageSizeResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardReportController extends Controller
{

    public function totalMerk (Request $req) {
        if (have_permission('dashboard_view')) {
            $req->merge([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

             $result = app('GetTotalMerk')->execute($req->all());

            return datatables($result['data'] ?? [])->skipPaging()
            ->toJson();
        }
        return view('errors.403');
    }


    public function totalAset (Request $req) {
        if (have_permission('dashboard_view')) {
            $req->merge([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
             $result = app('GetTotalAset')->execute($req->all());
            return datatables($result['data'] ?? [])->skipPaging()
            ->toJson();
        }
        return view('errors.403');
    }

    public function teknisiAktifPerMaintenanceSelesai (Request $req) {
        if (have_permission('dashboard_view')) {
            $req->merge([
                'filter_type' => $req->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            // $arr = array ( 0 => "lorem", 1 => "ipsum", 2 => "dolor");
            // return $str = implode (", ", $arr);
            $result = app('TeknisiPerMAintenanceSelesaiChart')->execute($req->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ],200);
        }
        return view('errors.403');
    }

    public function totalJadwalKerja (Request $req) {
        if (have_permission('dashboard_view')) {
            $req->merge([
                'filter_type' => $req->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $result = app('TotalJadwalKerja')->execute($req->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ],200);
        }
        return view('errors.403');
    }

    public function totalKomplain (Request $req) {
        if (have_permission('dashboard_view')) {
            $req->merge([
                'filter_type' => $req->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $result = app('TotalKomplain')->execute($req->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ],200);
        }
        return view('errors.403');
    }

    public function totalEngineeringImageSize (Request $req) {
        if (have_permission('dashboard_view')) {

            // if (!Cache::get("get_total_engineering_image_size")) {
            
                $result = app('GetTotalEngineeringImageSizeService')->execute($req->all());
                $data = GetTotalEngineeringImageSizeResource::collection($result['data']);

                // Cache::put("get_total_engineering_image_size", $data, now()->addHours(1));
            // } else {
            //     $data = Cache::get("get_total_engineering_image_size");
            // }

            return response()->json([
                'success' => true,
                'data' => $data
            ],200);
        }
        return view('errors.403');
    }

    // public function totalSecurityImageSize (Request $req) {
    //     if (have_permission('dashboard_view')) {

    //         // if (!Cache::get("get_total_security_image_size")) {
            
    //             $result = app('GetTotalSecurityImageSizeService')->execute($req->all());
    //             $data = GetTotalSecurityImageSizeResource::collection($result['data']);

    //             // Cache::put("get_total_security_image_size", $data, now()->addHours(1));
    //         // } else {
    //         //     $data = Cache::get("get_total_security_image_size");
    //         // }

    //         return response()->json([
    //             'success' => true,
    //             'data' => $data
    //         ],200);
    //     }
    //     return view('errors.403');
    // }

    // public function totalHousekeepingImageSize (Request $req) {
    //     if (have_permission('dashboard_view')) {

    //         // if (!Cache::get("get_total_housekeeping_image_size")) {
            
    //             $result = app('GetTotalHousekeepingImageSizeService')->execute($req->all());
    //             $data = GetTotalHousekeepingImageSizeResource::collection($result['data']);

    //         //     Cache::put("get_total_housekeeping_image_size", $data, now()->addHours(1));
    //         // } else {
    //         //     $data = Cache::get("get_total_housekeeping_image_size");
    //         // }

    //         return response()->json([
    //             'success' => true,
    //             'data' => $data
    //         ],200);
    //     }
    //     return view('errors.403');
    // }
}


// - jumlah equipment ( nanti bs dilihat per type misal ac, listrik dll )

// - total jadwal.kerja ( yg dijadwal vs dimaintain ) perbulan / tahun

// - total komplen ( perminggu / perbulan  / pertahun )

// - jumlah teknisi vs pemenuhan jadwal.kerja dan  komplen

// - Kang tambah lg.. utk aseet / equupment per lantai, per merk / brand
