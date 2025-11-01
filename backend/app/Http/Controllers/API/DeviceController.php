<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeviceController extends Controller
{
    public function registerDevice(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'developer_id' => 'required|exists:developers,id',
            'device_id' => 'required|string',
            'device_name' => 'required|string',
            'mac_address' => 'required|string',
            'ip_address' => 'required|ip'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        $device = Device::create([
            'developer_id' => $request->developer_id,
            'device_id' => $request->device_id,
            'device_name' => $request->device_name,
            'mac_address' => $request->mac_address,
            'ip_address' => $request->ip_address,
            'is_approved' => false // Requires manual approval
        ]);

        return response()->json([
            'success' => true,
            'device' => $device,
            'message' => 'Device registered successfully. Waiting for approval.'
        ]);
    }

    public function index(Request $request)
    {
        $devices = Device::with('developer')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($devices);
    }

    public function approveDevice($id)
    {
        $device = Device::findOrFail($id);
        $device->update(['is_approved' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Device approved successfully'
        ]);
    }

    public function revokeDevice($id)
    {
        $device = Device::findOrFail($id);
        $device->update(['is_approved' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Device access revoked successfully'
        ]);
    }
}