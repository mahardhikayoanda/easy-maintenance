<?php
namespace App\Exports;

use App\Http\Resources\Security\GuestBook\Visitor\GetSCRVisitorReportResource;
use App\Models\Site;
use App\Traits\Identifier;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SCRVisitorReportExport implements FromView, ShouldAutoSize, WithEvents, WithStyles
{
    use Identifier;
    protected $data;

    public function __construct ($request)
    {
        $this->data = $request;
    }

    public function view(): View
    {
        //Filter Date
        $date_filter = $this->data['visitor_date_range'];
        //Filter Site
        $site_filter_name = 'Semua Site';
        if ($this->data['site_uuid'] != null) {
            $site_filter_name = Site::where('uuid', $this->data['site_uuid'])->first()->name;
        }

        //Filter Status
        $visitor_status_filter_name = 'Semua Status';
        if ($this->data['visitor_status'] != null) {
            $visitor_status_filter_name = ucwords(str_replace("_", " ", $this->data['visitor_status']));
        }

        $data = app('GetSCRVisitorService')->execute($this->data)['data'];

        $visitor = GetSCRVisitorReportResource::collection($data)->jsonSerialize();

        return view('export.visitor_report', [
            'visitor' => $visitor,
            'date_filter' => $date_filter,
            'site_filter_name' => $site_filter_name,
            'visitor_status_filter_name' => $visitor_status_filter_name
        ]);
    }

    public function registerEvents(): array
    {
        return [

        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('C:E')->getAlignment()->setWrapText(true);

        $sheet->getStyle('A6:J6')->applyFromArray([
            'font' => [
                'color' => ['rgb' => 'FFFFFF'], // putih
                'bold' => true,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'], // biru tua
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

    }
}
