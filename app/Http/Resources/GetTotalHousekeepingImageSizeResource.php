<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetTotalHousekeepingImageSizeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'upkeep_report_image' => $this->format_bytes($this->upkeep_report_image),
            'upkeep_complaint_image' => $this->format_bytes($this->upkeep_complaint_image),
            'housekeeping_complaint_image' => $this->format_bytes($this->housekeeping_complaint_image),
            'housekeeping_incident_image' => $this->format_bytes($this->housekeeping_incident_image),
        ];
    }

    private function format_bytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        if ($bytes <= 0) {
            return '0 KB';
        }
        $pow = floor(log($bytes, 1024));
        $pow = min($pow, count($units) - 1);
        $value = $bytes / (1024 ** $pow);

        return round($value, $precision) . ' ' . $units[$pow];
    }
}