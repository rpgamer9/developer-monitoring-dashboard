<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GitLabService
{
    private $baseUrl;
    private $token;

    public function __construct()
    {
        $this->baseUrl = config('services.gitlab.url');
        $this->token = config('services.gitlab.token');
    }

    public function handleWebhook($payload)
    {
        try {
            $eventType = $payload['object_kind'] ?? 'unknown';
            $project = $payload['project'] ?? [];
            $user = $payload['user'] ?? [];
            $repository = $payload['repository'] ?? [];

            $activityData = [
                'event_type' => $eventType,
                'project_name' => $project['name'] ?? 'Unknown',
                'user_name' => $user['name'] ?? 'Unknown',
                'user_email' => $user['email'] ?? 'unknown@example.com',
                'repository_url' => $repository['git_http_url'] ?? '',
                'ref' => $payload['ref'] ?? '',
                'commits' => $payload['commits'] ?? [],
            ];

            // Map GitLab events to our activity types
            $activityType = $this->mapEventToActivityType($eventType, $payload);
            $description = $this->generateActivityDescription($eventType, $activityData);

            // Find or create developer
            $developer = $this->findOrCreateDeveloper($activityData['user_email'], $activityData['user_name']);

            // Log the activity
            $securityService = app(SecurityService::class);
            $securityService->logActivity([
                'developer_id' => $developer->id,
                'activity_type' => $activityType,
                'description' => $description,
                'ip_address' => request()->ip(),
                'device_id' => 'gitlab-webhook',
                'mac_address' => '00:00:00:00:00:00',
                'metadata' => $activityData
            ]);

            return ['status' => 'success', 'message' => 'Webhook processed'];

        } catch (\Exception $e) {
            Log::error('GitLab webhook error: ' . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    private function mapEventToActivityType($eventType, $payload)
    {
        $mapping = [
            'push' => 'push',
            'tag_push' => 'push',
            'merge_request' => 'merge',
            'issue' => 'issue_update',
            'note' => 'comment',
            'pipeline' => 'pipeline',
            'build' => 'build'
        ];

        return $mapping[$eventType] ?? 'unknown';
    }

    private function generateActivityDescription($eventType, $data)
    {
        $descriptions = [
            'push' => "Pushed {$data['commits_count'] ?? 0} commits to {$data['ref']}",
            'merge_request' => "Created merge request for {$data['ref']}",
            'issue' => "Updated issue in {$data['project_name']}",
            'pipeline' => "Pipeline executed for {$data['ref']}"
        ];

        return $descriptions[$eventType] ?? "GitLab event: {$eventType}";
    }

    private function findOrCreateDeveloper($email, $name)
    {
        $developer = \App\Models\Developer::where('email', $email)->first();

        if (!$developer) {
            $developer = \App\Models\Developer::create([
                'name' => $name,
                'email' => $email,
                'gitlab_user_id' => $email, // Using email as identifier
                'is_active' => true
            ]);
        }

        return $developer;
    }

    public function getProjectMembers($projectId)
    {
        try {
            $response = Http::withHeaders([
                'PRIVATE-TOKEN' => $this->token
            ])->get("{$this->baseUrl}/api/v4/projects/{$projectId}/members");

            return $response->successful() ? $response->json() : [];
        } catch (\Exception $e) {
            Log::error('GitLab API error: ' . $e->getMessage());
            return [];
        }
    }
}