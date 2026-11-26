<?php

namespace App\Http\Requests\Api\Housekeeping\Complaint;

use App\Helpers\FormRequestApi;

class RejectHSKComplaintRequest extends FormRequestApi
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
        $complaint = app('GetHSKComplaintService')->execute([
            'complaint_uuid' => $this->complaint_uuid,
        ])['data'];

        if (!isset($complaint)) {
            throw new \Exception('Complaint not found');
        }

        if ($complaint->status_name != 'Waiting Approval') {
            throw new \Exception('Complaint status not waiting');
        }

        $this->merge([
            "complaint" => $complaint,
            "complaint_uuid" => $this->complaint_uuid,
            "manager_uuid" => auth()->user()->uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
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
            'reject_reason' => ['required']
        ];
    }

}
