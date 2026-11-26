<?php

namespace App\Http\Requests\Api\Security\Complaint;

use App\Helpers\FormRequestApi;
use App\Models\Security\Complaint\SCRComplaint;
use App\Models\User;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class AcceptSCRComplaintRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
      function authorize(): bool
    {
        return have_permission('manager_mobile_access');
    }

    public function prepareForValidation(): void
    {
        $complaint = app('GetSCRComplaintService')->execute([
            'complaint_uuid' => $this->complaint_uuid,
        ])['data'];

        if (!isset($complaint)) {
            throw new \Exception('Complaint not found');
        }

        if ($complaint->status != 2) {
            throw new \Exception('Complaint status not waiting');
        }

        if (isset($complaint['image']) and $complaint['image'] !== ''){
            $complaint_images = implode(',',$complaint['image']->pluck('uuid')->toArray());
        } else{
            $complaint_images = null;
        }

        $this->merge([
            'manager_uuid' => Auth::user()->uuid,
            "complaint" => $complaint,
            "complaint_uuid" => $this->complaint_uuid,
            'complaint_images' => $complaint_images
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
            'complaint_uuid' => ['nullable', 'uuid', new ExistsUuid(new SCRComplaint)],
        ];
    }

}
