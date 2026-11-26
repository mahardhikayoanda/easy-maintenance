<?php

namespace App\Http\Resources\Security\MasterData\Area;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetSCRAreaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //site
        $site = [];
        if (isset($this->areaLocation)) {
            $site = [
                "name" => $this->areaLocation->site->name,
                "code" => $this->areaLocation->site->code
            ];
        }

        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'description' => $this->description,
            'site' => $site,
            'area_location' => [
                'uuid' => $this->areaLocation->uuid,
                'name' => $this->areaLocation->name,
                'code' => $this->areaLocation->code
            ]
        ];
    }
}