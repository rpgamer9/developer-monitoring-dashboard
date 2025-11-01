<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working!',
        'timestamp' => now()->toISOString(),
        'status' => 'success'
    ]);
});

// Public API routes - no authentication required
Route::prefix('v1')->group(function () {

    // Dashboard stats
    Route::get('/dashboard/stats', function () {
        return response()->json([
            'total_activities' => 150,
            'suspicious_activities' => 12,
            'today_activities' => 8,
            'high_risk_activities' => 5,
            'suspicious_percentage' => 8.0,
            'total_developers' => 5,
            'total_devices' => 8,
            'status' => 'demo_data'
        ]);
    });

    // Log activity
    Route::post('/activities/log', function (Request $request) {
        $validator = Validator::make($request->all(), [
            'developer_id' => 'required|integer',
            'activity_type' => 'required|string|in:clone,pull,push,copy,unauthorized_access',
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

        $data = $request->all();

        // Simulate processing
        $isSuspicious = in_array($data['activity_type'], ['copy', 'unauthorized_access']);
        $riskLevel = $isSuspicious ? 'high' : 'low';

        return response()->json([
            'success' => true,
            'activity_id' => 'demo_' . uniqid(),
            'is_suspicious' => $isSuspicious,
            'risk_level' => $riskLevel,
            'message' => 'Activity logged successfully',
            'timestamp' => now()->toISOString()
        ]);
    });

    // Get activities
    Route::get('/activities', function () {
        $demoActivities = [
            [
                'id' => 1,
                'developer_id' => 1,
                'activity_type' => 'clone',
                'description' => 'Cloned repository from GitLab',
                'ip_address' => '192.168.1.100',
                'device_id' => 'device-001',
                'risk_level' => 'low',
                'is_suspicious' => false,
                'created_at' => now()->subMinutes(5)->toISOString()
            ],
            [
                'id' => 2,
                'developer_id' => 2,
                'activity_type' => 'push',
                'description' => 'Pushed changes to main branch',
                'ip_address' => '192.168.1.101',
                'device_id' => 'device-002',
                'risk_level' => 'low',
                'is_suspicious' => false,
                'created_at' => now()->subMinutes(15)->toISOString()
            ],
            [
                'id' => 3,
                'developer_id' => 3,
                'activity_type' => 'copy',
                'description' => 'Copied repository to external device',
                'ip_address' => '192.168.1.102',
                'device_id' => 'device-003',
                'risk_level' => 'high',
                'is_suspicious' => true,
                'created_at' => now()->subMinutes(30)->toISOString()
            ]
        ];

        return response()->json([
            'data' => $demoActivities,
            'total' => count($demoActivities),
            'status' => 'success'
        ]);
    });

    // Get suspicious activities
    Route::get('/activities/suspicious', function () {
        $suspiciousActivities = [
            [
                'id' => 3,
                'developer_id' => 3,
                'activity_type' => 'copy',
                'description' => 'Copied repository to external device',
                'ip_address' => '192.168.1.102',
                'device_id' => 'device-003',
                'risk_level' => 'high',
                'is_suspicious' => true,
                'created_at' => now()->subMinutes(30)->toISOString()
            ]
        ];

        return response()->json([
            'data' => $suspiciousActivities,
            'total' => count($suspiciousActivities),
            'status' => 'success'
        ]);
    });

    // Developers endpoint
    Route::get('/developers', function () {
        $developers = [
            [
                'id' => 1,
                'name' => 'John Developer',
                'email' => 'john@company.com',
                'is_active' => true,
                'last_activity' => now()->subMinutes(10)->toISOString()
            ],
            [
                'id' => 2,
                'name' => 'Jane Programmer',
                'email' => 'jane@company.com',
                'is_active' => true,
                'last_activity' => now()->subMinutes(25)->toISOString()
            ]
        ];

        return response()->json([
            'data' => $developers,
            'total' => count($developers),
            'status' => 'success'
        ]);
    });
});

// GitLab webhook
Route::post('/webhooks/gitlab', function (Request $request) {
    return response()->json([
        'status' => 'received',
        'message' => 'GitLab webhook processed successfully',
        'timestamp' => now()->toISOString()
    ]);
});

// Add to existing routes
Route::post('/webhooks/gitlab', [GitLabController::class, 'handleWebhook']);
Route::get('/devices/pending', [DeviceController::class, 'getPendingDevices']);
Route::put('/devices/{id}/approve', [DeviceController::class, 'approveDevice']);
Route::put('/devices/{id}/revoke', [DeviceController::class, 'revokeDevice']);
Route::post('/encryption/trigger', [EncryptionController::class, 'triggerEncryption']);
