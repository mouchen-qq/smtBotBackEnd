<?php

namespace App\Services\Core\ApiProviders;

use Illuminate\Support\Facades\Log;

class FacebookGraphAPI
{
    private $baseUrl = 'https://graph.facebook.com/v22.0/';
    
    private $accessToken;

    public function __construct($accessToken = null)
    {
        $this->accessToken = $accessToken;
    }

    /**
     * Make a cURL request to the Facebook Graph API
     *
     * @param string $endpoint - The endpoint to send the request to (e.g., 'me', 'user-id/posts').
     * @param array $params - Parameters to send with the request.
     * @param string $method - The HTTP method (GET, POST, etc.).
     * @return mixed
     */
    public function connectToFacebook($endpoint, $params = [], $method = 'GET')
    {
        $ch = curl_init();

        $url = $this->baseUrl . $endpoint;

        if ($method == 'GET' && !empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
        ]);

        if ($method == 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        }

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return [
                'error' => 'cURL Error: ' . curl_error($ch),
            ];
        }

        curl_close($ch);

        //Log::info(['data' => $response]);
        return json_decode($response, true) ?? [];
    }
}
