<?php

namespace App\Http\Resources\Housekeeping\Incident;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetHSKIncidentDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $photos = [];
        if ($this->incidentReportImage && !$this->incidentReportImage->isEmpty()) {
            foreach ($this->incidentReportImage as $image) {
                $photos[] = [
                    'uuid' => $image->photo->uuid,
                    'url' => $image->photo->url
                ];
            }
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
            'caused' => $this->caused,
            'source_of_problem' => $this->source_of_problem,
            'follow_up' => $this->follow_up,
            'remark' => $this->remark,
            'is_approve' => ($this->is_approve == 1) ? true : false,
            'approved_at' => $this->approved_at,
            'area_location' => [
                'uuid' => $this->areaLocation->uuid,
                'name' => $this->areaLocation->name,
            ],
            'area' => [
                'uuid' => $this->area->uuid,
                'name' => $this->area->name,
            ],
            'housekeeper' => [
                'uuid' => $this->housekeeper->uuid,
                'name' => $this->housekeeper->name,
            ],
            'manager' => $manager,
            'incident_report_image' => $photos
        ];
    }
}