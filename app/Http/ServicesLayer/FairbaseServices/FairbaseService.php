<?php

namespace App\Http\ServicesLayer\FairbaseServices;

use Illuminate\Support\Facades\Http;
// use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Client as GoogleClient;

class FairbaseService
{
    public function pushNotification(string $deviceToken, string $title, string $body, string $action_type, string $target_id)
    {

        $firebaseData = $this->getFirebaseData();
        $projectId = $firebaseData['projectId']; 
        $accessToken = $firebaseData['accessToken'];
        
        if ($deviceToken == 'all') {
            $key = 'topic'; 
            $value = 'all';
        }else {
            $key = 'token'; 
            $value = $deviceToken;
        }
        $payload = [
            'message' => [
                $key => $value,
                // 'topic' => 'all',
                // 'token' => $deviceToken,
                'notification' => [
                    'title' => $title,
                    'body'  => $body,
                ],
                'data' => [
                    'target_id'  => $target_id,
                    'action_type'  => $action_type,
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                ],
            ],
        ];
        $response = Http::withToken($accessToken)->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);  
        return $response->json();

    }

    public function getFirebaseData()
    {
        $credentialsPath = base_path('app/Http/ServicesLayer/FairbaseServices/albhkaly-eeacd-firebase-adminsdk-fbsvc-dcea3ee0b0.json');
        $credentials = json_decode(file_get_contents($credentialsPath), true);
        $response['projectId'] = $credentials['project_id'];    
        
        $client = new GoogleClient();
        $client->setAuthConfig($credentialsPath); 
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging'); 
        $token = $client->fetchAccessTokenWithAssertion();
        $response['accessToken'] = $token['access_token'];
        return $response;
    }


    // public function pushNotification(string $deviceToken, string $title, string $body, string $action_type, string $target_id)
    // {

    //     $firebaseData = $this->getFirebaseData();
    //     $accessToken = $firebaseData['accessToken'];
    //     $url = $firebaseData['url'];

    //     $payload = [
    //         'message' => [
    //             'token' => $deviceToken,
    //             // 'topic' => 'all',
    //             'notification' => [
    //                 'title' => $title,
    //                 'body'  => $body,
    //             ],
    //             'data' => [ 
    //                 'target_id'  => $target_id,
    //                 'action_type'  => $action_type,
    //                 'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
    //             ],
    //         ],
    //     ];
    //     $response = Http::withHeaders([
    //         'Authorization' => "Bearer $accessToken",
    //         'Content-Type' => 'application/json',
    //     ])->post($url, $payload);
    
    //     return $response->json();
    // }

    // public function getFirebaseData()
    // {
    //     $credentialsPath = base_path('app\Http\ServicesLayer\FairbaseServices\albhkaly-eeacd-firebase-adminsdk-fbsvc-dcea3ee0b0.json');
    //     $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
    //     $credentials = new ServiceAccountCredentials($scopes, $credentialsPath);
    //     $tokenData = $credentials->fetchAuthToken();
    //     $projectId = json_decode(file_get_contents($credentialsPath), true)['project_id'];
    //     $response['accessToken'] = $tokenData['access_token'];
    //     $response['url'] = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
    //     return $response;
    // }
}

