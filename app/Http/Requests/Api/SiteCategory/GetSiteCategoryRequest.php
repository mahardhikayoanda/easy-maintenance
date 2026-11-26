<?php

namespace App\Http\Requests\Api\SiteCategory;

use App\Helpers\FormRequestApi;

class GetSiteCategoryRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or have_permission('kategori_site_view')
        or auth()->user()->userRole->role_id == 2;
    }

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array
    */
    public function rules()
    {
        return [];
    }

}
