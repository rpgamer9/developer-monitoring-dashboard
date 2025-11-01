<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private $apiUrl;
    private $token;
    private $phoneNumberId;

    public function __construct()
    {
        $this->apiUrl = config('services.whatsapp.api_url');
        $this->token = config('services.whatsapp.token');
        $this->phoneNumberId = config('services.whatsapp.phone_number_id');
    }

    public function sendSecurityAlert($activity, $phoneNumber)
    {
        if (!$this->isConfigured()) {
            Log::warning('WhatsApp service not configured');
            return false;
        }

        $message = $this->formatAlertMessage($activity);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->token,
                'Content-Type' => 'application/json'
            ])->post("{$this->apiUrl}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phoneNumber,
                'type' => 'text',
                'text' => ['body' => $message]
            ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('WhatsApp notification failed: ' . $e->getMessage());
            return false;
        }
    }

    public function sendToSecurityTeam($activity)
    {
        $securityTeamNumbers = config('services.whatsapp.security_team', []);

        foreach ($securityTeamNumbers as $phoneNumber) {
            $this->sendSecurityAlert($activity, $phoneNumber);
        }
    }

    private function formatAlertMessage($activity)
    {
        $emoji = $activity['risk_level'] === 'high' ? '🚨' : '⚠️';
        return "{$emoji} *SECURITY ALERT*\n\n" .
               "Developer: {$activity['developer_name']}\n" .
               "Activity: {$activity['activity_type']}\n" .
               "Risk Level: " . strtoupper($activity['risk_level']) . "\n" .
               "IP: {$activity['ip_address']}\n" .
               "Time: " . now()->format('Y-m-d H:i:s') . "\n\n" .
               "Please review immediately!";
    }

    private function isConfigured()
    {
        return !empty($this->apiUrl) && !empty($this->token) && !empty($this->phoneNumberId);
    }
}