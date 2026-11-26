<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class ComplaintPublicFormController extends Controller
{
    public function complaintForm ($area_uuid) {
        $area = app('GetArea')->execute([
            'area_uuid' => $area_uuid
        ])['data'];

        if (empty($area))
        return view('errors.404');

        $support_categories = ["keamanan", "teknis", "kebersihan"];

       return view('complaint.public_form.index',[
        'area' => $area,
        'support_categories' => $support_categories
       ]);
    }

    public function submitForm (Request $request, $area_uuid) {
        if ($request->support_category == 'teknis') {
            $complaint_area_uuid = $area_uuid;
        } else if ($request->support_category == 'keamanan') {
            $complaint_area_uuid = $request->area_uuid;
        } else if ($request->support_category == 'kebersihan') {
            $complaint_area_uuid = $request->area_uuid;
        } else {
            throw new \Exception("Fitur Belum Ada");
        }

        $input_dto = [
            'area_uuid' => $complaint_area_uuid,
            'site_asset_uuid' => $request->site_asset_uuid,
            'area_location_uuid' => $request->area_location_uuid,
            'applicant_name' => $request->applicant_name,
            'applicant_phone_number' => $request->applicant_phone_number,
            'problem_detail' => $request->problem_detail,
            'special_request' => $request->special_request,
            'datetime' => now()->format('U'),
            'complaint_image' => $request->complaint_image,
            'source' => 2,
            'status' => 1,
            'lat' => $request->lat,
            'lng' => $request->lng
        ];

        if ($request->support_category == 'teknis') {
            $result = app('StoreComplaint')->execute($input_dto);
        } else if ($request->support_category == 'keamanan') {
            $result = app('StoreSCRComplaintService')->execute($input_dto, true);
        } else if ($request->support_category == 'kebersihan') {
            $result = app('StoreHSKComplaintService')->execute($input_dto);
        } else {
            throw new \Exception("Fitur Belum Ada");
        }

        $alert = (isset($result['error'])) ? 'danger' : 'success';
        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            } else {
                return redirect()->back()->withInput()->with($alert, $result['message']);
            }
        }
        return view('complaint.public_form.thank_you');
    }

    public function getAreaLocation(Request $req)
    {
        $area_for_complaint = app('GetArea')->execute([
            'area_uuid' => $req->area_for_complaint_uuid
        ])['data'];

        $req->merge([
            'with_pagination' => false,
            'site_uuid' => $area_for_complaint->site->uuid
        ]);
        
        if ($req->support_category == 'kebersihan') {
            $result = app('GetHSKAreaLocationService')->execute($req->all());
        } else {
            $result = app('GetSCRAreaLocationService')->execute($req->all());
        }

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? null
        ], $result['response_code']);
    }

    public function getArea(Request $req, $area_location_uuid = null)
    {
        $req->merge([
            'area_location_uuid' => $area_location_uuid,
            'with_pagination' => false,
        ]);

        if ($req->support_category == 'kebersihan') {
            $result = app('GetHSKAreaService')->execute($req->all());
        } else {
            $result = app('GetSCRAreaService')->execute($req->all());
        }

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? null
        ], $result['response_code']);
    }
}
