<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SiteCategory\GetSiteCategoryRequest;;

class SiteCategoryController extends Controller
{
    public function get(GetSiteCategoryRequest $req)
    {
        $dto = [
            'site_category_uuid' => $req->site_category_uuid,
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'page' => $req->page,
            'with_pagination' => true
        ];

        $result = app('GetSiteCategory')->execute($dto);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }
}
