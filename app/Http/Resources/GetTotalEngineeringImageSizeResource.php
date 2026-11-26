<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetTotalEngineeringImageSizeResource extends JsonResource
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
            'maintenance_report_image' => $this->format_bytes($this->maintenance_report_image),
            'maintenance_complaint_image' => $this->format_bytes($this->maintenance_complaint_image),
            'engineering_complaint_image' => $this->format_bytes($this->engineering_complaint_image),
            'engineering_incident_image' => $this->format_bytes($this->engineering_incident_image),
        ];
    }

    private function format_bytes(int $bytes, int $precision = 2): string
    {
        $units = ['B' ,'KB', 'MB', 'GB'];
        if ($bytes <= 0) {
            return '0 KB';
        }
        $pow = floor(log($bytes, 1024));
        $pow = min($pow, count($units) - 1);
        $value = $bytes / (1024 ** $pow);

        return round($value, $precision) . ' ' . $units[$pow];
    }
}