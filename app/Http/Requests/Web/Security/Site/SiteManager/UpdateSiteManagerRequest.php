<?php

namespace App\Http\Requests\Web\Security\Site\SiteManager;

use App\Models\Security\Site\SiteManager;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteManagerRequest extends FormRequest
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
        $site_id = Site::where('uuid', $this->site_uuid)->value('id');
        $manager_id = User::where('uuid', $this->manager_uuid)->value('id');

        $site_manager = SiteManager::where('site_id', $site_id)
            ->where('manager_id', $manager_id)
            ->first();

        $this->merge([
            'site_uuid' => $this->site_uuid,
            'manager_uuid' => $this->manager_uuid,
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
            //
        ];
    }
}
