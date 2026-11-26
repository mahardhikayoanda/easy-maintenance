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

class SCRPatrolScheduleAreaReport implements FromView,WithColumnWidths,WithStyles,WithEvents
{
    protected $data,$qr_image;
    public function __construct($data)
    {
        $this->data = $data['data'];
        $this->qr_image = $data['qr_image'];
    }

    public function view(): View
    {
        return view('excel.security.patrol_schedule_area_report', ["data" => $this->data]);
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
                
                // === LOGIKA QR CODE (sudah benar) ===
                $qrPath = storage_path("app/public" . $this->qr_image);
                if (file_exists($qrPath)) {
                    $drawingQR = new Drawing();
                    $drawingQR->setName('qr-image');
                    $drawingQR->setPath($qrPath);
                    $drawingQR->setHeight(100);
                    $drawingQR->setCoordinates('H5'); // Koordinat H5 (di atas kolom H)
                    $drawingQR->setOffsetY(2);
                    $drawingQR->setOffsetX(5);
                    $drawingQR->setWorksheet($sheet);
                } else {
                    Log::warning("File QR Code tidak ditemukan: " . $qrPath);
                }
                
                // === LOGIKA UNTUK GAMBAR DINAMIS DAN STYLING "YA, TIDAK" ===
                $startRow = 11; // Baris ke-11 adalah tempat loop @foreach Anda dimulai

                foreach ($this->data->patrolScheduleAreaReports as $index => $patrol_schedule_area_report) {
                    $currentRow = $startRow + $index;

                    // Set tinggi baris agar gambar & teks muat
                    $sheet->getRowDimension($currentRow)->setRowHeight(80);

                    // --- Logika untuk Gambar (dari sebelumnya) ---
                    $setOffsetX = 5; 
                    $imageWidth = 70; 

                    foreach ($patrol_schedule_area_report->patrolScheduleAreaReportImages as $imageReport) {
                        $path = public_path('img/no_picture.png'); // Default
                        if (isset($imageReport->photo)) {
                            $path = storage_path('app/public/' . $imageReport->photo->location . '/' . $imageReport->photo->name . "." . $imageReport->photo->extension);
                        }

                        if (file_exists($path)) {
                            $drawing = new Drawing();
                            $drawing->setPath($path);
                            $drawing->setHeight(70); 
                            $drawing->setCoordinates('F' . $currentRow); // Mulai di kolom F
                            $drawing->setOffsetX($setOffsetX);
                            $drawing->setOffsetY(5);
                            $drawing->setWorksheet($sheet);
                            $setOffsetX += ($imageWidth + 5); 
                        } else {
                            Log::warning("File Patrol Image tidak ditemukan: " . $path);
                        }
                    }

                    // --- BARU: Logika RichText untuk "Ya, Tidak" (di kolom A) ---
                    $cellCoordinate = 'A' . $currentRow;
                    $richText = new RichText();

                    // 1. Tambahkan Judul
                    $richText->createText($patrol_schedule_area_report->title . "\n(");

                    // 2. Loop kondisi (Ya, Tidak)
                    $conditions = $patrol_schedule_area_report->patrolReportConditions;
                    $totalConditions = count($conditions);

                    foreach ($conditions as $c_index => $condition) {
                        // Ambil data (handle jika $condition adalah object atau array)
                        $conditionText = is_object($condition) ? $condition->condition : $condition['condition'];
                        $isChecked = is_object($condition) ? $condition->is_checked : $condition['is_checked'];

                        // Buat "Text Run" (segmen teks dengan style sendiri)
                        $textRun = $richText->createTextRun($conditionText);

                        if ($isChecked) {
                            $textRun->getFont()->setBold(true);
                            $textRun->getFont()->setColor(new Color('FF000000')); // Hitam
                        } else {
                            $textRun->getFont()->setBold(false);
                            $textRun->getFont()->setColor(new Color('FF808080')); // Abu-abu
                        }

                        // Tambahkan koma jika bukan yang terakhir
                        if ($c_index < $totalConditions - 1) {
                            $richText->createText(', ');
                        }
                    }

                    // 3. Tambahkan kurung tutup
                    $richText->createText(')');
                    
                    // 4. Timpa isi sel dengan RichText dan aktifkan wrap
                    $sheet->getCell($cellCoordinate)->setValue($richText);
                    $sheet->getStyle($cellCoordinate)->getAlignment()->setWrapText(true);
                    $sheet->getStyle($cellCoordinate)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP); // Align Top
                }
            },
        ];
    }
}
