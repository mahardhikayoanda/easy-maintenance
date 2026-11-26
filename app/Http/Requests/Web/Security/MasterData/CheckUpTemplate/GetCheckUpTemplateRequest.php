<?php

namespace App\Http\Requests\Web\Security\MasterData\CheckUpTemplate;

use App\Models\Security\MasterData\CheckUpTemplate;
use App\Rules\ExistsUuid;
use Illuminate\Foundation\Http\FormRequest;

class GetCheckUpTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('security_check_up_template_view');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
