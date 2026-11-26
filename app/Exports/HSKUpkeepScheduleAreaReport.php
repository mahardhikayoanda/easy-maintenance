<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\FromView;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Style\Color;

class HSKUpkeepScheduleAreaReport implements FromView, WithColumnWidths, WithStyles, WithEvents
{
    protected $data, $qr_image;
    
    public function __construct($data)
    {
        $this->data = $data['data'];
        $this->qr_image = $data['qr_image'];
    }

    public function view(): View
    {
        return view('excel.housekeeping.upkeep_schedule_area_report', ["data" => $this->data]);
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getRowDimension(10)->setRowHeight(20);
        $sheet->getStyle('B8')->getAlignment()->setWrapText(true);

        return [
            1    => ['font' => ['bold' => true, 'size' => 18]],
            'A10:H10' => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 20,
            'C' => 15,
            'D' => 15,
            'E' => 15,
            'F' => 20,
            'G' => 20,
            'H' => 20,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // QR CODE
                $qrPath = storage_path("app/public" . $this->qr_image);
                if (file_exists($qrPath)) {
                    $drawingQR = new Drawing();
                    $drawingQR->setName('qr-image');
                    $drawingQR->setPath($qrPath);
                    $drawingQR->setHeight(100);
                    $drawingQR->setCoordinates('H5');
                    $drawingQR->setOffsetY(2);
                    $drawingQR->setOffsetX(5);
                    $drawingQR->setWorksheet($sheet);
                } else {
                    Log::warning("File QR Code tidak ditemukan: " . $qrPath);
                }
                
                // Dynamic images and RichText styling
                $startRow = 11;

                foreach ($this->data->upkeepScheduleAreaReports as $index => $upkeep_schedule_area_report) {
                    $currentRow = $startRow + $index;

                    // Set row height
                    $sheet->getRowDimension($currentRow)->setRowHeight(80);

                    // Images logic
                    $setOffsetX = 5; 
                    $imageWidth = 70; 

                    foreach ($upkeep_schedule_area_report->upkeepScheduleAreaReportImages as $imageReport) {
                        $path = public_path('img/no_picture.png'); // Default
                        if (isset($imageReport->photo) && $imageReport->photo->name && $imageReport->photo->extension && $imageReport->photo->location) {
                            $path = storage_path('app/public/' . $imageReport->photo->location . '/' . $imageReport->photo->name . "." . $imageReport->photo->extension);
                        }

                        if (file_exists($path)) {
                            $drawing = new Drawing();
                            $drawing->setPath($path);
                            $drawing->setHeight(70); 
                            $drawing->setCoordinates('F' . $currentRow);
                            $drawing->setOffsetX($setOffsetX);
                            $drawing->setOffsetY(5);
                            $drawing->setWorksheet($sheet);
                            $setOffsetX += ($imageWidth + 5); 
                        } else {
                            Log::warning("File Upkeep Image tidak ditemukan: " . $path);
                        }
                    }

                    // RichText for conditions (in column A)
                    $cellCoordinate = 'A' . $currentRow;
                    $richText = new RichText();

                    // Add title
                    $title = $upkeep_schedule_area_report->checkUpItem->title ?? $upkeep_schedule_area_report->title ?? '-';
                    $richText->createText($title . "\n(");

                    // Loop conditions
                    $conditions = $upkeep_schedule_area_report->upkeepReportConditions;
                    $totalConditions = count($conditions);

                    foreach ($conditions as $c_index => $condition) {
                        $conditionText = is_object($condition) ? $condition->condition : $condition['condition'];
                        $isChecked = is_object($condition) ? $condition->is_checked : $condition['is_checked'];

                        $textRun = $richText->createTextRun($conditionText);

                        if ($isChecked) {
                            $textRun->getFont()->setBold(true);
                            $textRun->getFont()->setColor(new Color('FF000000')); // Black
                        } else {
                            $textRun->getFont()->setBold(false);
                            $textRun->getFont()->setColor(new Color('FF808080')); // Gray
                        }

                        if ($c_index < $totalConditions - 1) {
                            $richText->createText(', ');
                        }
                    }

                    // Close bracket
                    $richText->createText(')');
                    
                    // Set cell value with RichText and enable wrap
                    $sheet->getCell($cellCoordinate)->setValue($richText);
                    $sheet->getStyle($cellCoordinate)->getAlignment()->setWrapText(true);
                    $sheet->getStyle($cellCoordinate)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
                }
            },
        ];
    }
}
