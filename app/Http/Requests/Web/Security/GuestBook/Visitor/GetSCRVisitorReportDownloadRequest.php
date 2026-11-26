<?php

namespace App\Http\Requests\Web\Security\GuestBook\Visitor;

use Illuminate\Foundation\Http\FormRequest;

class GetSCRVisitorReportDownloadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('security_visitor_download');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
