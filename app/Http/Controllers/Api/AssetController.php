<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Site\GetSiteRequest;;

class AssetController extends Controller
{
    public function get(GetSiteRequest $req)
    {
        $dto = [
            'site_asset_uuid' => $req->site_asset_uuid,
            'site_uuid' => $req->site_uuid,
            'asset_category_uuid' => $req->asset_category_uuid,
            'asset_sub_category_uuid' => $req->asset_sub_category_uuid,
            'asset_brand_uuid' => $req->asset_brand_uuid,
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'page' => $req->page,
            'with_pagination' => true
        ];

        if (auth()->user()->userRole->role_id == 3)
        $dto['site_id_in'] = auth()->user()->arrayOfSiteAccess();

        $result = app('GetSiteAsset')->execute($dto);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }
}
