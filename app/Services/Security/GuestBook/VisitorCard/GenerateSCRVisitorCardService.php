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

class GenerateSCRVisitorCardService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        // return $this->results['data'] = $dto;

        // $url_link = $dto['visitor_card']['site']['photo']['url'];
        // $path = ltrim(parse_url($url_link, PHP_URL_PATH), '/');
        // return $this->results['data'] = $path;
        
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

            $img = Image::read(public_path('/img/Lanyard-2.png'));

            $img->text(strtoupper($dto['visitor_card']['card_type']) . ' PASS', $img->width() / 2, 160, function($font) {
                $font->file(public_path('font/OpenSans-Bold.ttf'));
                $font->size(60);
                $font->color('#000000');
                $font->align('center');
                $font->valign('middle');
            });

            $img->text("{$dto['visitor_card']['card_number']}", $img->width() / 2, 552, function($font) {
                $font->file(public_path('font/Inter-Bold.ttf'));
                $font->size(60);
                $font->color('#FFFFFF');
                $font->align('center');
                $font->valign('middle');
            });

            //logo
            // if ((isset($dto['visitor_card']['site']['photo'] )) && $dto['visitor_card']['site']['photo'] != null) {
            //     $url = $dto['visitor_card']['site']['photo']['url'];
            //     $path = ltrim(parse_url($url, PHP_URL_PATH), '/');
            //     // preg_match('/storage\/image\/.+/', $url, $matches);
            //     // $no_picture = Image::read($matches[0]);
            //     $no_picture = Image::read($path);
            // } else {
            //     $no_picture = Image::read(public_path('/img/no_picture.png'));
            // }
            
            // $no_picture->resize(50, 50);
            // $img->place($no_picture, 'top-left', 40, 680);

            $image_path_to_read = public_path('/img/no_picture.png');

            if ((isset($dto['visitor_card']['site']['photo'])) && $dto['visitor_card']['site']['photo'] != null) {
                $url = $dto['visitor_card']['site']['photo']['url'];
                $relative_path = ltrim(parse_url($url, PHP_URL_PATH), '/');
                
                $server_path = public_path($relative_path);

                if (file_exists($server_path) && is_readable($server_path)) {
                    $image_path_to_read = $server_path;
                }
            }

            $no_picture = Image::read($image_path_to_read);

            $no_picture->resize(50, 50);
            $img->place($no_picture, 'top-left', 40, 680);

            $img->text("{$dto['visitor_card']['site']['name']}", 110, 705, function($font) {
                $font->file(public_path('font/Inter-Bold.ttf'));
                $font->size(28);
                $font->color('#000000');
                $font->align('left');
                $font->valign('middle');
            });

            //address
            $address = $dto['visitor_card']['site']['address'];
            $characterLimit = 47; 

            $lines = explode("\n", wordwrap($address, $characterLimit, "\n"));

            $x = 40;
            $y = 760;
            $lineHeight = 30;

            foreach ($lines as $line) {
                $img->text($line, $x, $y, function($font) {
                    $font->file(public_path('font/Inter.ttf'));
                    $font->size(22);
                    $font->color('#000000');
                    $font->align('left');
                    $font->valign('bottom');
                });
                
                $y += $lineHeight; 
            }

            $img->text("EM Apps", $img->width() / 2, 922, function($font) {
                $font->file(public_path('font/Inter.ttf'));
                $font->size(24);
                $font->color('#000000');
                $font->align('center');
                $font->valign('middle');
            });

            $qrPath = storage_path('app/public' . $output_file);
            $img->place($qrPath, 'center', 0, -137);
            $img->save(storage_path('/app/public'.  $output_file));
        }

        $this->results['message'] = "Visitor QR successfully generated";
        $this->results['data'] = $output_file ;
    }

    public function prepare ($dto) {
        $dto['visitor_card'] = app('GetSCRVisitorCardService')->execute([
            'visitor_card_uuid' => $dto['visitor_card_uuid'],
            'with' => ['site.photo']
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
