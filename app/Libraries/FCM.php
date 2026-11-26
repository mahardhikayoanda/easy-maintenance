<?php

namespace App\Libraries;

use Google\Client;

class FCM
{
    public static function getAccessToken($service_account_path)
    {
        $client = new Client;
        $client->setAuthConfig($service_account_path);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->useApplicationDefaultCredentials();
        $token = $client->fetchAccessTokenWithAssertion();

        return $token['access_token'];
    }

    public static function sendMessage($access_token, $project_id, $message)
    {
        $url = 'https://fcm.googleapis.com/v1/projects/' . $project_id . '/messages:send';
        $headers = [
            'Authorization: Bearer ' . $access_token,
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['message' => $message]));
        $response = curl_exec($ch);

        if ($response === false)
            throw new \Exception('Curl error: ' . curl_error($ch));

        curl_close($ch);

        return json_decode($response, true);
    }


    public static function execute($topics, $notification, $data = [])
    {
        $service_account_path =  storage_path('maxima-rei-em-firebase-adminsdk-fbsvc-5be29178f8.json');

        // Your Firebase project ID
        $project_id = 'maxima-rei-em';
        if ($data === null || count($data) === 0) {
            $payload = (object)[];
        } else {
            $payload = $data;
        }

        $message = [
            "topic" => env("FCM_ENV")."-".$topics,
            'notification' => $notification,
            'data' => $payload
        ];

        try {
            $access_token = FCM::getAccessToken($service_account_path);
            $response = FCM::sendMessage($access_token, $project_id, $message);

            return $response;
        } catch (\Exception $e) {
           throw new \Exception('Error: ' . $e->getMessage());
        }
    }
}
