<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetTotalSecurityImageSizeResource extends JsonResource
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
            'patrol_report_image' => $this->format_bytes($this->patrol_report_image),
            'patrol_complaint_image' => $this->format_bytes($this->patrol_complaint_image),
            'security_complaint_image' => $this->format_bytes($this->security_complaint_image),
            'security_incident_image' => $this->format_bytes($this->security_incident_image),
            'visitor_image' => $this->format_bytes($this->visitor_in_size + $this->visitor_out_size)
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