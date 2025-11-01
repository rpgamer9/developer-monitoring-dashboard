<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DeveloperActivity;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ActivityController extends Controller
{
    private $securityService;

    public function __construct(SecurityService $securityService)
    {
        $this->securityService = $securityService;
    }

    public function logActivity(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'developer_id' => 'required|exists:developers,id',
            'repository_id' => 'nullable|exists:repositories,id',
            'activity_type' => 'required|string',
            'description' => 'required|string',
            'ip_address' => 'required|ip',
            'device_id' => 'required|string',
            'mac_address' => 'required|string',
            'metadata' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            $activity = $this->securityService->logActivity($request->all());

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
        $activities = DeveloperActivity::with(['developer', 'repository'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($activities);
    }

    public function getSuspiciousActivities()
    {
        $activities = DeveloperActivity::with(['developer', 'repository'])
            ->where('is_suspicious', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($activities);
    }

    public function getDashboardStats()
    {
        $totalActivities = DeveloperActivity::count();
        $suspiciousActivities = DeveloperActivity::where('is_suspicious', true)->count();
        $todayActivities = DeveloperActivity::whereDate('created_at', today())->count();
        $highRiskActivities = DeveloperActivity::where('risk_level', 'high')->count();

        return response()->json([
            'total_activities' => $totalActivities,
            'suspicious_activities' => $suspiciousActivities,
            'today_activities' => $todayActivities,
            'high_risk_activities' => $highRiskActivities,
            'suspicious_percentage' => $totalActivities > 0 ? 
                round(($suspiciousActivities / $totalActivities) * 100, 2) : 0
        ]);
    }
}