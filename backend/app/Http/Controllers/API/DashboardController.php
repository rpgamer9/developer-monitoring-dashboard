<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DeveloperActivity;
use App\Models\Developer;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getStats()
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
                round(($suspiciousActivities / $totalActivities) * 100, 2) : 0,
            'total_developers' => Developer::count(),
            'total_devices' => Device::where('is_approved', true)->count()
        ]);
    }
}