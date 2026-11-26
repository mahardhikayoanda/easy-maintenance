<?php

namespace App\Http\Requests\Api\Security\GuestBook\Visitor;;

use App\Helpers\FormRequestApi;
use App\Models\Security\GuestBook\SCRVisitor;
use App\Rules\ExistsUuid;

class GetSCRVisitorRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            // 'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'visitor_uuid' => $this->visitor_uuid,
            'sort_by' => 'status',
            'sort_type' => 'asc' 
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'visitor_uuid' => ['nullable', 'uuid', new ExistsUuid(new SCRVisitor)],
        ];
    }
}