<?php

namespace App\Http\Requests\Site;

use App\Helpers\FormRequest;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;

class StoreSiteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return have_permission('user_create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'site_category_uuid' => [ 'required', 'uuid', new ExistsUuid('site_categories') ],
            'image' => ['required', 'mimes:jpg,jpeg,png','max:2000'],
            'name' => ['required', 'string', new UniqueData(new Site, 'name')],
            'code' => ['required', 'string', new UniqueData(new Site, 'code')],
            'address' => ['required','min:5'],
            'description' => ['nullable'],
        ];
    }
}
