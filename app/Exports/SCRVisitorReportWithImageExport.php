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
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class SCRVisitorReportWithImageExport implements FromView, ShouldAutoSize, WithEvents, WithStyles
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

        $this->data = GetSCRVisitorReportResource::collection($data)->jsonSerialize();

        return view('export.visitor_report_with_image', [
            'visitor' => $this->data,
            'date_filter' => $date_filter,
            'site_filter_name' => $site_filter_name,
            'visitor_status_filter_name' => $visitor_status_filter_name
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                $startRow = 7; 

                foreach ($this->data as $index => $item) {
                    $currentRow = $startRow + $index;

                    $sheet->getRowDimension($currentRow)->setRowHeight(50);

                    if ($item['identity_link'] != null) {
                        $this->addImage($sheet, $item['identity_link'], 'H' . $currentRow);
                    }

                    if ($item['photo_in_link'] != null) {
                        $this->addImage($sheet, $item['photo_in_link'], 'I' . $currentRow);
                    }

                    if ($item['photo_out_link'] != null) {
                        $this->addImage($sheet, $item['photo_out_link'], 'J' . $currentRow);
                    }
                }
            },
        ];
    }

    private function addImage($sheet, $link, $coordinates)
    {
        $baseUrl = url('/'); 

        $relativePath = str_replace($baseUrl, '', $link);
        
        $path = public_path($relativePath);

        if (file_exists($path)) {
            $drawing = new Drawing();
            $drawing->setName('Image');
            $drawing->setDescription('Image');
            $drawing->setPath($path);
            $drawing->setHeight(60);
            $drawing->setCoordinates($coordinates);
            $drawing->setOffsetX(5);
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($sheet);
        } else {
            \Log::warning("File export excel tidak ditemukan di path: " . $path);
        }
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('C:E')->getAlignment()->setWrapText(true);

        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(20);

        $sheet->getStyle('A6:J6')->applyFromArray([
            'font' => [
                'color' => ['rgb' => 'FFFFFF'],
                'bold' => true,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

    }
}
