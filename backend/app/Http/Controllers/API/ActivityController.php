<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DeveloperActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ActivityController extends Controller
{
    public function logActivity(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'developer_id' => 'required|exists:developers,id',
            'activity_type' => 'required|string',
            'description' => 'required|string',
            'ip_address' => 'required|ip',
            'device_id' => 'required|string',
            'mac_address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            $activity = DeveloperActivity::create([
                'developer_id' => $request->developer_id,
                'activity_type' => $request->activity_type,
                'description' => $request->description,
                'ip_address' => $request->ip_address,
                'device_id' => $request->device_id,
                'risk_level' => $this->calculateRiskLevel($request->all()),
                'is_suspicious' => $this->isSuspiciousActivity($request->all()),
                'metadata' => $request->metadata ?? []
            ]);

            return response()->json([
                'success' => true,
                'activity_id' => $activity->id,
                'is_suspicious' => $activity->is_suspicious
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to log activity',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getActivities(Request $request)
    {
        $activities = DeveloperActivity::with(['developer'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($activities);
    }

    public function getSuspiciousActivities()
    {
        $activities = DeveloperActivity::with(['developer'])
            ->where('is_suspicious', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($activities);
    }

    public function handleGitLabWebhook(Request $request)
    {
        // Handle GitLab webhook events
        return response()->json(['status' => 'received']);
    }

    private function calculateRiskLevel($data)
    {
        $riskLevel = 'low';

        if ($data['activity_type'] === 'copy' || $data['activity_type'] === 'unauthorized_access') {
            $riskLevel = 'high';
        }

        return $riskLevel;
    }

    private function isSuspiciousActivity($data)
    {
        return $this->calculateRiskLevel($data) === 'high';
    }
}