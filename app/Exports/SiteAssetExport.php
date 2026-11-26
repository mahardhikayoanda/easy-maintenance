<?php

namespace App\Exports;

use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SiteAssetExport implements FromCollection,WithColumnWidths, WithHeadings, WithMapping, ShouldAutoSize, WithEvents, WithStyles {

    public $query;
    public function __construct($query){
        $this->query = $query;
    }



    public function headings(): array
    {
        return [
            'Gambar QR',
            'Nama',
            'Tipe',
            'Lokasi',
            'Site',
            'Kategori',
            'Sub-Kategori',
            'Merk',
            'Template Pengecekan',
        ];
    }

    public function map($item): array
    {
        return [
            '',
            $item->name,
            $item->asset_type,
            $item->asset_location,
            $item->site->name,
            $item->assetCategory->name ?? '-',
            $item->assetSubCategory->name ?? '-',
            $item->assetBrand->name ?? '-',
            (isset($item->handlingTypeTemplate) ? $item->handlingTypeTemplate->name : ( ($item->handling_type_template_id == -99) ? 'Kategori' : 'Custom'))
        ];
    }

    public function collection()
    {
        return $this->query;
    }

    public function setImage($workSheet) {
        $this->collection()->each(function($asset,$index) use($workSheet) {
            $qr_image = app('GenerateQrImage')->execute([
                'site_asset_uuid' => $asset->uuid
            ]);
            if ($qr_image['data']!=null) {
                $path = storage_path('app/public'. $qr_image['data']);
                $drawing = new Drawing();
                $drawing->setName('qr-image-'.$asset['name']);
                $drawing->setDescription('qr-image-'.$asset['name']);
                $drawing->setPath($path);
                $drawing->setHeight(80);
                $drawing->setCoordinates('A'.($index+2));
                $drawing->setWorksheet($workSheet);
            }

        });
    }

    public function registerEvents():array {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                 $columns = ["B", "C", "D", "E", "F", "G", "H", "I","G"];
                $event->sheet->getDefaultRowDimension()->setRowHeight(60);
                foreach ($columns as $column) {
                    $event->sheet->getColumnDimension($column)->setAutoSize(true);
                }
                $event->sheet->getDelegate()->getStyle('A1:W1000')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $workSheet = $event->sheet->getDelegate();
                $this->setImage($workSheet);
            },
        ];
    }
    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 10,
            'C' => 10,
            'D' => 10,
            'E' => 10,
            'F' => 10,
            'G' => 10,
            'H' => 10,
            'I' => 10,
        ];
    }
}
