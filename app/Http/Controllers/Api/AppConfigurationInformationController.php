<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AppConfigurationInformation\GetPrivacyPolicyRequest;
use App\Http\Requests\Api\AppConfigurationInformation\GetSupportRequest;
use App\Http\Requests\Api\AppConfigurationInformation\GetTermAndConditionRequest;

class AppConfigurationInformationController extends Controller
{
    public function getSupport (GetSupportRequest $req) {
        $dto = [
            'code' => 'support_whatsapp_number'
        ];

        $result  = app('GetAppConfigurationInformation')->execute($dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'][0],
        ], $result['response_code']);
    }

    public function getTermAndCondition (GetTermAndConditionRequest $req) {
        $dto = [
            'code' => 'term_and_condition'
        ];

        $result  = app('GetAppConfigurationInformation')->execute($dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'][0],
        ], $result['response_code']);
    }

    public function getPrivacyPolicy (GetPrivacyPolicyRequest $req) {

        $dto = [
            'code' => 'privacy_policy'
        ];

        $result  = app('GetAppConfigurationInformation')->execute($dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'][0],
        ], $result['response_code']);
    }
}
