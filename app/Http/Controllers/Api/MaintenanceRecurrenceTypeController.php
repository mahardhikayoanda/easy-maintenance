<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MaintenanceRecurrenceTypeController extends Controller
{
    public function get (Request $req) 
    {
        $result = app('GetMaintenanceRecurrenceType')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }
}
