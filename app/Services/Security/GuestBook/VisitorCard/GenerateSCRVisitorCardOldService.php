<?php
namespace App\Services\Security\GuestBook\VisitorCard;

use App\Exceptions\CustomException;
use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Rules\ExistsUuid;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\Laravel\Facades\Image; 
use Illuminate\Support\Facades\Storage;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GenerateSCRVisitorCardOldService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        
        $file_name = "Visitor Card - {$dto['visitor_card']['site']['name']} - {$dto['visitor_card']['card_number']} .png";
        $output_file = '/generated_qr/'.$file_name;

        if (!Storage::disk('public')->has($file_name)) {
            $qr_data = "{$dto['visitor_card']['qr_string']}";

            $image = QrCode::format('png')
            ->size(200)
            ->color(0,0,0)
            ->backgroundColor(255,255,255)
            ->eyeColor(0, 21, 84, 160, 85, 86, 82)
            ->eyeColor(1, 21, 84, 160, 85, 86, 82)
            ->eyeColor(2, 21, 84, 160, 85, 86, 82)
            ->merge('img/maxima-logo.png', .12, true)
            ->generate($qr_data);
            Storage::disk('public')->put($output_file, $image);

            $img = Image::create(400, 600)->fill('#FFFFFF');

            //logo
            $no_picture = Image::read(public_path('/img/no_picture.png'));
            $no_picture->resize(50, 50);
            $img->place($no_picture, 'top-left', $img->width() / 8, 428);

            $img->text('VISITOR PASS', $img->width() / 2, 70, function($font) {
                $font->file(public_path('font/OpenSans-Bold.ttf'));
                $font->size(50);
                $font->color('#000000');
                $font->align('center');
                $font->valign('middle');
            });

            //Background
            $boxHeight = 60;
            $bgColor = '#105799';

            $x = $img->width() / 2;
            $y = 500 - ($boxHeight / 2);

            $img->drawRectangle(80, 360, function ($draw) use ($boxHeight, $bgColor) {
                $draw->width(320);
                $draw->height($boxHeight);
                $draw->background($bgColor);
            });

            $img->text("{$dto['visitor_card']['card_number']}", 150, 390, function($font) {
                $font->file(public_path('font/OpenSans-Bold.ttf'));
                $font->size(50);
                $font->color('#FFFFFF');
                $font->align('center');
                $font->valign('middle');
            });

            $img->text("{$dto['visitor_card']['site']['name']}", 110, 450, function($font) {
                $font->file(public_path('font/Inter-Bold.ttf'));
                $font->size(28);
                $font->color('#000000');
                $font->align('left');
                $font->valign('middle');
            });

            $img->text("{$dto['visitor_card']['site']['address']}", $img->width() / 8, 500, function($font) {
                $font->file(public_path('font/Inter.ttf'));
                $font->size(22);
                $font->color('#000000');
                $font->align('left');
                $font->valign('middle');
            });

            $img->text("Maxima Rei", $img->width() / 2, 560, function($font) {
                $font->file(public_path('font/Inter.ttf'));
                $font->size(20);
                $font->color('#000000');
                $font->align('center');
                $font->valign('middle');
            });

            // $img->drawRectangle(0, 0, function ($draw) use ($img) {
            //     $draw->width(500);
            //     $draw->height(2000);
            //     $draw->border('#1554A0', 7);
            // });

            $qrPath = storage_path('app/public' . $output_file);
            $img->place($qrPath, 'center', 0, -80);
            $img->save(storage_path('/app/public'.  $output_file));
        }

        $this->results['message'] = "Visitor QR successfully generated";
        $this->results['data'] = $output_file ;

    }

    public function prepare ($dto) {
        $dto['visitor_card'] = app('GetSCRVisitorCardService')->execute([
            'visitor_card_uuid' => $dto['visitor_card_uuid'],
            'with' => ['site']
        ])['data'];

        if ($dto['visitor_card'] == null ) {
            throw new CustomException('Visitor Card not found', 400);
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'visitor_card_uuid' => ['required', 'uuid', new ExistsUuid(new SCRVisitorCard)]
        ];
    }

}
