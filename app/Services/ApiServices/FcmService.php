<?php

namespace App\Services\ApiServices;


use GuzzleHttp\Exception\RequestException;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;

class FcmService
{
    protected $credentialsPath;
    protected $projectId;

    public function __construct()
    {
        $this->credentialsPath = config('services.fcm.credentialsPath');
        $this->projectId = config('services.fcm.project_id');
    }

    public function sendNotification($to, $title, $body)
    {
        // Load Service Account credentials from JSON file
        $credentials = new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/firebase.messaging',
            $this->credentialsPath
        );

        // Get an OAuth 2.0 token
        $authToken = $credentials->fetchAuthToken()['access_token'];
        $to = $to ?: "dummy_device_token_for_testing";

        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        foreach ($to as $token) {
            $payload = [
                'message' => [
                    'token' => $token,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                    'data' => [
                        'title' => $title,
                        'body' => $body,
                        'click_action' => "FLUTTER_NOTIFICATION_CLICK"
                    ],
                    'android' => [
                        'priority' => "high",
                    ],
                    'apns' => [
                        'headers' => [
                            'apns-priority' => '10',
                        ],
                        'payload' => [
                            'aps' => [
                                'content-available' => 1,
                                'badge' => 5,
                                'priority' => "high",
                            ]
                        ]
                    ]
                ]
            ];
        
            try {
                $response = Http::withToken($authToken)->post($url, $payload);
                logger('Notification response: ' . $response->body()); // سجل الاستجابة
            } catch (RequestException $e) {
                logger('Notification error: ' . $e->getMessage());
            }
        }

    }
}