<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Site\GetSiteAssetCategoryCounterRequest;
use App\Http\Requests\Api\Site\GetSiteMaintenanceStatusCounterRequest;
use App\Http\Requests\Api\Site\GetSiteRequest;
use App\Models\SiteAsset;

class SiteController extends Controller
{
    public function get(GetSiteRequest $req)
    {
        $dto = [
            'site_uuid' => $req->site_uuid,
            'site_category_uuid' => $req->site_category_uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'page' => $req->page,
            // 'with_pagination' => true
        ];

        $result = app('GetSite')->execute($dto);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' =>  (!empty($result['data'])) ? $result['data']->transform(function ($dt) {
                $dt['count_asset'] = SiteAsset::where('site_id',$dt->id)->where('deleted_at',null)->count();
                return $dt;
            }) : [],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function getSiteMaintenanceStatusCounter (GetSiteMaintenanceStatusCounterRequest $req) {
        $dto = [
            'site_uuid' => $req->site_uuid,
            'month' => $req->month,
            'year' => $req->year,
        ];

        $result = app('GetSiteMaintenanceStatusCounter')->execute($dto);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
        ], $result['response_code']);
    }

    public function getSiteAssetCategoryCounter (GetSiteAssetCategoryCounterRequest $req) {
        $dto = [
            'site_uuid' => $req->site_uuid,
        ];

        $result = app('GetSiteAssetCategoryCounter')->execute($dto);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
        ], $result['response_code']);
    }
}
