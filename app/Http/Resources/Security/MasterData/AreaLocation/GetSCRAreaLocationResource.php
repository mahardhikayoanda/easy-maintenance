<?php

namespace App\Http\Resources\Security\MasterData\AreaLocation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetSCRAreaLocationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $site = [];
        if (isset($engineeringArea)) {
            $site = [
                "name" => $this->site->name,
                "code" => $this->site->code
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