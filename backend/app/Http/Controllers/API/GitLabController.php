<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\GitLabService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GitLabController extends Controller
{
    private $gitlabService;

    public function __construct(GitLabService $gitlabService)
    {
        $this->gitlabService = $gitlabService;
    }

    public function handleWebhook(Request $request)
    {
        // Verify GitLab secret token
        $secretToken = $request->header('X-Gitlab-Token');
        $expectedToken = config('services.gitlab.webhook_secret');

        if ($expectedToken && $secretToken !== $expectedToken) {
            Log::warning('Invalid GitLab webhook token');
            return response()->json(['error' => 'Invalid token'], 403);
        }

        $payload = $request->all();
        $result = $this->gitlabService->handleWebhook($payload);

        // Send real-time notification if suspicious
        if (isset($payload['is_suspicious']) && $payload['is_suspicious']) {
            $this->sendRealTimeAlert($payload);
        }

        return response()->json($result);
    }

    private function sendRealTimeAlert($activity)
    {
        // Broadcast real-time alert
        event(new \App\Events\SuspiciousActivity($activity));

        // Send Slack notification
        $slackService = app(\App\Services\SlackService::class);
        $slackService->sendSecurityAlert($activity);
    }
}