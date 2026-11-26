<?php

namespace App\Http\Resources\Housekeeping\MasterData\AreaLocation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetHSKAreaLocationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $site = [];
        if (isset($housekeepingArea)) {
            $site = [
                "name" => $this->housekeepingArea->site->name,
                "code" => $this->housekeepingArea->site->code
            ];
        }

        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'code' => $this->code,
            'site' => $site
        ];
    }
}