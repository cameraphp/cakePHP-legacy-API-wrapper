<?php

namespace App\Service;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class NotificationService
{
    private $client;
    private $apiBaseUrl;

    public function __construct($apiBaseUrl = 'http://localhost:4000/api')
    {
        $this->client = new Client([
            'base_uri' => $apiBaseUrl,
            'timeout'  => 5.0,
        ]);
        $this->apiBaseUrl = $apiBaseUrl;
    }

    /**
     * Sends a notification via the modern Node.js service.
     *
     * @param string $recipient Email or User ID
     * @param string $message   Message content
     * @param string $type      Type of notification (email, sms, push)
     * @return array Response data from the API
     * @throws \Exception
     */
    public function sendNotification($recipient, $message, $type = 'email')
    {
        try {
            $response = $this->client->request('POST', 'notify', [
                'json' => [
                    'recipient' => $recipient,
                    'message'   => $message,
                    'type'      => $type
                ]
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();

            if ($statusCode >= 200 && $statusCode < 300) {
                return json_decode($body, true);
            } else {
                throw new \Exception("API returned error status: $statusCode");
            }

        } catch (GuzzleException $e) {
            // Log the error in a real application
            throw new \Exception("Failed to communicate with modern service: " . $e->getMessage());
        }
    }
}
