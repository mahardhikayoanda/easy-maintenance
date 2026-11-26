<?php

namespace App\Http\Resources\Housekeeping\Complaint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetHSKComplaintDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'uuid' => $this->uuid,
            'title' => $this->applicant_name,
            'area' => [
                'uuid' => $this->area->uuid,
                'name' => $this->area->name 
            ],
            'area_location' => [
                'uuid' => $this->area->areaLocation->uuid,
                'name' => $this->area->areaLocation->name            ],  
            'datetime' => $this->datetime,
            'applicant' => [
               'name' => $this->applicant_name,
               'phone' => $this->applicant_phone_number,
            ],
            'problem_detail' => $this->problem_detail,
            'special_request' => $this->special_request,
            'status' => [
                'name' => $this->status_name,
                'code' => $this->status
            ],
            'reject_reason' => $this->reject_reason,
            'photo' => $this->image->map(function ($img) {
                return [
                    'uuid' => $img->uuid,
                    'url' => $img->url
                ];
            }),
        ];
    }
}