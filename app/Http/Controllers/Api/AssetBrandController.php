<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AssetBrand\GetAssetBrandRequest;;

class AssetBrandController extends Controller
{
    public function get(GetAssetBrandRequest $req)
    {
        $dto = [
            'asset_brand_uuid' => $req->asset_brand_uuid,
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'page' => $req->page,
            'with_pagination' => true
        ];

        $result = app('GetAssetBrand')->execute($dto);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ],$result['response_code']);
    }
}
