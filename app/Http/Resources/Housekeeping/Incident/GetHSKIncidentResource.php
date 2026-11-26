<?php

namespace App\Http\Resources\Housekeeping\Incident;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetHSKIncidentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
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
            'manager' => $manager
        ];
    }
}