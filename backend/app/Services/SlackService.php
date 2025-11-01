<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SlackService
{
    private $webhookUrl;
    private $channel;

    public function __construct()
    {
        $this->webhookUrl = config('services.slack.webhook_url');
        $this->channel = config('services.slack.channel', '#monitoring');
    }

    public function sendSecurityAlert($activity)
    {
        if (!$this->webhookUrl) {
            Log::warning('Slack webhook URL not configured');
            return false;
        }

        $message = $this->formatAlertMessage($activity);

        try {
            $response = Http::post($this->webhookUrl, [
                'channel' => $this->channel,
                'username' => 'Security Bot',
                'icon_emoji' => ':warning:',
                'attachments' => [
                    [
                        'color' => $activity['risk_level'] === 'high' ? '#ff0000' : '#ffcc00',
                        'title' => 'Security Alert - Suspicious Activity Detected',
                        'fields' => [
                            [
                                'title' => 'Developer',
                                'value' => $activity['developer_name'] ?? 'Unknown',
                                'short' => true
                            ],
                            [
                                'title' => 'Activity Type',
                                'value' => $activity['activity_type'] ?? 'Unknown',
                                'short' => true
                            ],
                            [
                                'title' => 'Description',
                                'value' => $activity['description'] ?? 'No description',
                                'short' => false
                            ],
                            [
                                'title' => 'Risk Level',
                                'value' => strtoupper($activity['risk_level'] ?? 'unknown'),
                                'short' => true
                            ],
                            [
                                'title' => 'IP Address',
                                'value' => $activity['ip_address'] ?? 'Unknown',
                                'short' => true
                            ],
                            [
                                'title' => 'Timestamp',
                                'value' => now()->toDateTimeString(),
                                'short' => true
                            ]
                        ],
                        'footer' => 'Developer Monitoring System',
                        'ts' => now()->timestamp
                    ]
                ]
            ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Slack notification failed: ' . $e->getMessage());
            return false;
        }
    }

    public function sendDailyReport($stats)
    {
        $message = $this->formatDailyReport($stats);

        try {
            $response = Http::post($this->webhookUrl, [
                'channel' => $this->channel,
                'username' => 'Daily Report Bot',
                'icon_emoji' => ':bar_chart:',
                'text' => $message
            ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Slack daily report failed: ' . $e->getMessage());
            return false;
        }
    }

    private function formatAlertMessage($activity)
    {
        $emoji = $activity['risk_level'] === 'high' ? '🚨' : '⚠️';
        return "{$emoji} *Security Alert* \n" .
               "• *Developer:* {$activity['developer_name']}\n" .
               "• *Activity:* {$activity['activity_type']}\n" .
               "• *Risk Level:* {$activity['risk_level']}\n" .
               "• *IP:* {$activity['ip_address']}\n" .
               "• *Time:* " . now()->toDateTimeString();
    }

    private function formatDailyReport($stats)
    {
        return "📊 *Daily Security Report*\n" .
               "• Total Activities: {$stats['total_activities']}\n" .
               "• Suspicious Activities: {$stats['suspicious_activities']}\n" .
               "• High Risk: {$stats['high_risk_activities']}\n" .
               "• Success Rate: " . (100 - $stats['suspicious_percentage']) . "%";
    }
}