<?php
namespace App\Services\Config;

use App\Exceptions\CustomException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\Laravel\Facades\Image; 
use Illuminate\Support\Facades\Storage;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GenerateQrInternalAreaImage extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $file_name = preg_replace('/[^a-z0-9]/i', '_', $dto['area']->areaLocation->site->name) .' - '. preg_replace('/[^a-z0-9]/i', '_', $dto['area']->name).'.png';
        $output_file = '/generated_qr/'.$file_name;

        if (!Storage::disk('public')->has($file_name)) {
            $image = QrCode::format('png')
            ->size(430)
            // ->size(180)
            // ->style('round')
            ->color(0,0,0)
            ->backgroundColor(255,255,255)
            ->eyeColor(0, 21, 84, 160, 85, 86, 82)
            ->eyeColor(1, 21, 84, 160, 85, 86, 82)
            ->eyeColor(2, 21, 84, 160, 85, 86, 82)
            ->merge('img/maxima-logo.png', .12, true)
            ->generate($dto['area']->uuid);
            Storage::disk('public')->put($output_file, $image);

            $img = Image::read(public_path('/img/no_picture.png'));
            // $img = Image::make(public_path('/img/no_picture_old.png'));

            $img->text( $dto['area']->areaLocation->site->name .' - '. $dto['area']->name, 250, 488, function($font) {
            // $img->text( $dto['site_asset']->site->name .' - '. $dto['site_asset']->name,110, 220, function($font) {
                $font->file(public_path('font/OpenSans-Bold.ttf'));
                $font->size(22);
                $font->color('#000');
                $font->align('center');
                $font->valign('bottom');
                $font->angle(0);
            });

            $img->drawRectangle(0, 0, function ($draw) {
                $draw->width(500);
                $draw->height(500);
                $draw->border('#1554A0', 7);
            });

            $qrPath = storage_path('app/public' . $output_file);
            $img->place($qrPath, 'center');
            $img->save(storage_path('/app/public'.  $output_file));
        }

        $this->results['message'] = "Site asset QR successfully generated";
        $this->results['data'] = $output_file ;

    }

    public function prepare ($dto) {
        if ($dto['type'] == 'security') {
            $dto['area'] = app('GetSCRAreaService')->execute([
                'area_uuid' => $dto['area_uuid']
            ])['data'];

            if ($dto['area'] == null ) {
                throw new CustomException('Security area not found', 400);
            }
        } else {
            $dto['area'] = app('GetHSKAreaService')->execute([
                'area_uuid' => $dto['area_uuid']
            ])['data'];

            if ($dto['area'] == null ) {
                throw new CustomException('Houskeeping area not found', 400);
            }
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
        ];
    }

}
