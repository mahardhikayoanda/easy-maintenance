<?php

namespace App\Http\Resources\Security\Incident;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetSCRIncidentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $photos = null;
        if ($this->incidentReportImage && !$this->incidentReportImage->isEmpty()) {
            $image = $this->incidentReportImage[0]; 

            $photos = [
                'uuid' => $image->photo->uuid,
                'url' => $image->photo->url
            ];
        }

        $manager = null;
        if (isset($this->manager)) {
            $manager = [
                'uuid' => $this->manager->uuid,
                'name' => $this->manager->name,
            ];
        }

        return [
            'uuid' => $this->uuid,
            'datetime' => $this->datetime,
            'incident' => $this->incident,
            'is_approve' => ($this->is_approve == 1) ? true : false,
            'area_location' => [
                'uuid' => $this->securityAreaLocation->uuid,
                'name' => $this->securityAreaLocation->name,
            ],
            'area' => [
                'uuid' => $this->securityArea->uuid,
                'name' => $this->securityArea->name,
            ],
            'security' => [
                'uuid' => $this->security->uuid,
                'name' => $this->security->name,
            ],
            'manager' => $manager,
            'incident_report_image' => $photos
        ];
    }
}