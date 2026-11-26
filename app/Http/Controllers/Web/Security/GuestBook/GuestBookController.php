<?php

namespace App\Http\Controllers\Web\Security\GuestBook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuestBookController extends Controller
{
    public function generateVisitorCard(Request $request)
    {
       
        $qr_image = app('GenerateVisitorCardService')->execute([
            // 'site_asset_uuid' => $site_asset_uuid
        ]);

        if ($qr_image['response_code'] != 200) {
            return 'no qr found';
        }

        return Storage::download('/public'.  $qr_image['data']);
    }
}