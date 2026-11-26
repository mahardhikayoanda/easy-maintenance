<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FileStorage\UploadImageRequest;
use App\Models\FileStorage;
use Illuminate\Http\Request;

class FileStorageController extends Controller
{
    public function uploadImage(UploadImageRequest $req)
    {
        $dto = [
            'file' =>  (is_array($req->image)) ? $req->image[0] : $req->image ,
            'location' => ($req->category ?? 'image') . '/'. now()->format('Y-m-d'),
            'filesystem' => $req->filesystem ?? 'public',
            'compress' =>true
        ];

        $file_storage = app('StoreFileStorage')->execute($dto);
        return response()->json([
            'success' => ( isset($file_storage['error']) ? false : true ),
            'message' => $file_storage['message'],
            'data' => $file_storage['data'],
        ], $file_storage['response_code']);
    }

    public function get (Request $req, $uuid) {
        return response()->json([
            'success' => true,
            'message' => 'File successfully fetched',
            'data' => FileStorage::where('uuid', $uuid)->first(),
        ], 200);
    }
}
