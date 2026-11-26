<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AssetSubCategory\GetAssetSubCategoryRequest;;

class AssetSubCategoryController extends Controller
{
    public function get(GetAssetSubCategoryRequest $req)
    {
        $dto = [
            'asset_category_uuid' => $req->asset_category_uuid,
            'asset_sub_category_uuid' => $req->asset_sub_category_uuid,
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'page' => $req->page,
            'with_pagination' => true
        ];

        $result = app('GetAssetSubCategory')->execute($dto);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }
}
