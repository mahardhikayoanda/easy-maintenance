<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\WithDrawings;

class MaintenanceAssetExport implements FromView,WithColumnWidths,WithStyles,WithDrawings
{
    protected $data,$qr_image;
    public function __construct($data)
    {
        $this->data = $data['data'];
        $this->qr_image = $data['qr_image'];
    }

    public function view(): View
    {
        return view('excel.maintenance_asset.maintenance_asset_report', ["data" => $this->data]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true,'size'=>18]],
        ];
    }
    // "<img src='".url()."' width='130px' />"
    public function columnWidths(): array
    {

        $Efinal = 0;
        $Hfinal = 0;
        $data = $this->data;

        foreach ($data->maintenanceAssetReport as $maintenance_asset_report) {
            $E = 0;
            $H = 0;
            foreach ($maintenance_asset_report->maintenanceAssetReportImageBefore as $row) {
                $E+=30;
            }
            foreach ($maintenance_asset_report->maintenanceAssetReportImageAfter as $row) {
                $H+=30;
            }
            if ($E>$Efinal) $Efinal = $E;
            if ($H>$Hfinal) $Hfinal = $H;
        }
        return [
            'A' => 15,
            'B' => 20,
            'C' => 25,
            'D' => 20,
            'E' => $Efinal,
            'F' => 25,
            'G' => 20,
            'H' => $Hfinal,
        ];
    }

    public function drawings()
    {
        $data = $this->data;
        $drawings = [];
        //LOGO
        if($data->maintenanceSchedule->site->photo_id!=null) {
            $drawing = new Drawing();
            $drawing->setName('logo-easy-maintenance');
            $drawing->setPath(storage_path("app/public/".$data->maintenanceSchedule->site->photo->location."/".$data->maintenanceSchedule->site->photo->name.".".$data->maintenanceSchedule->site->photo->extension));
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
            $drawings[0] = $drawing;
        } else {
            $drawing = new Drawing();
            $drawing->setName('logo-easy-maintenance');
            $drawing->setPath(public_path('img/maxima-logo.png'));
            $drawing->setHeight(100);
            $drawing->setCoordinates('A1');
            $drawings[0] = $drawing;
        }

        $drawing = new Drawing();
        $drawing->setName('qr-image');
        $drawing->setPath(storage_path("app/public$this->qr_image"));
        $drawing->setHeight(100);
        $drawing->setCoordinates('H5');
        $drawing->setOffsetY("2");
        $drawing->setOffsetX("5");
        $drawings[1] = $drawing;

        $index = 11;
        foreach ($data->maintenanceAssetReport as $maintenance_asset_report) {
            $setOffsetX = 2;
            foreach ($maintenance_asset_report->maintenanceAssetReportImageBefore as $row) {
                if (isset($row->photo)) {
                    $drawing = new Drawing();
                    $drawing->setName('img');
                    $drawing->setPath(storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension));
                    $drawing->setWidth(200);
                    $drawing->setCoordinates('E'.$index);
                    $drawing->setOffsetY("5");
                    $drawing->setOffsetX($setOffsetX);
                    $drawings[] = $drawing;
                    $setOffsetX+=202;
                } else {
                    $drawing = new Drawing();
                    $drawing->setName('img');
                    $drawing->setPath(public_path('img/no_picture.png'));
                    $drawing->setWidth(200);
                    $drawing->setCoordinates('E'.$index);
                    $drawing->setOffsetY("5");
                    $drawing->setOffsetX($setOffsetX);
                    $drawings[] = $drawing;
                    $setOffsetX+=202;
                }
            }
            $setOffsetX = 2;
            foreach ($maintenance_asset_report->maintenanceAssetReportImageAfter as $row) {
                if (isset($row->photo)) {
                    $drawing = new Drawing();
                    $drawing->setName('img');
                    $drawing->setPath(storage_path('app/public/'.$row->photo->location.'/'. $row->photo->name.".".$row->photo->extension));
                    $drawing->setWidth(200);
                    $drawing->setCoordinates('H'.$index);
                    $drawing->setOffsetY("5");
                    $drawing->setOffsetX($setOffsetX);
                    $drawings[] = $drawing;
                    $setOffsetX+=202;
                } else {
                    $drawing = new Drawing();
                    $drawing->setName('img');
                    $drawing->setPath(public_path('img/no_picture.png'));
                    $drawing->setWidth(200);
                    $drawing->setCoordinates('H'.$index);
                    $drawing->setOffsetY("5");
                    $drawing->setOffsetX($setOffsetX);
                    $drawings[] = $drawing;
                    $setOffsetX+=202;
                }

            }
            $index++;
        }


        //image after

        return $drawings;
    }

}
