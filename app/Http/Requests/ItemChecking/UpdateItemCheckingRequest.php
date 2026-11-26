<?php

namespace App\Http\Requests\ItemChecking;

use App\Helpers\FormRequest;
use App\Rules\ExistsUuid;

class UpdateItemCheckingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return have_permission('security_item_checking_update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')],
            'asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')],
            'checker_name' => ['required', 'string', 'min:2', 'max:255'],
            'checking_date' => ['required', 'date'],
            'items_to_check' => ['required', 'string'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'priority' => ['nullable', 'in:low,medium,high'],
            'findings' => ['nullable', 'string'],
            'recommendations' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'site_uuid.required' => 'Site harus dipilih',
            'site_uuid.uuid' => 'Format site tidak valid',
            'asset_uuid.required' => 'Asset harus dipilih',
            'asset_uuid.uuid' => 'Format asset tidak valid',
            'checker_name.required' => 'Nama pemeriksa harus diisi',
            'checker_name.min' => 'Nama pemeriksa minimal 2 karakter',
            'checking_date.required' => 'Tanggal pengecekan harus diisi',
            'checking_date.date' => 'Format tanggal pengecekan tidak valid',
            'items_to_check.required' => 'Item yang diperiksa harus diisi',
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status harus berupa: pending, in_progress, atau completed',
            'priority.in' => 'Prioritas harus berupa: low, medium, atau high',
        ];
    }
}
