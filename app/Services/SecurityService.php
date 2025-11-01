<?php

namespace App\Services;

use App\Models\Developer;
use App\Models\Device;
use App\Models\DeveloperActivity;
use App\Notifications\SuspiciousActivityNotification;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Notification;

class SecurityService
{
    public function checkDeviceAuthorization($developerId, $deviceId, $macAddress)
    {
        return Device::where('developer_id', $developerId)
            ->where('device_id', $deviceId)
            ->where('mac_address', $macAddress)
            ->where('is_approved', true)
            ->exists();
    }

    public function logActivity($data)
    {
        $activity = DeveloperActivity::create([
            'developer_id' => $data['developer_id'],
            'repository_id' => $data['repository_id'] ?? null,
            'activity_type' => $data['activity_type'],
            'description' => $data['description'],
            'ip_address' => $data['ip_address'],
            'device_id' => $data['device_id'],
            'risk_level' => $this->calculateRiskLevel($data),
            'is_suspicious' => $this->isSuspiciousActivity($data),
            'metadata' => $data['metadata'] ?? []
        ]);

        if ($activity->is_suspicious) {
            $this->handleSuspiciousActivity($activity);
        }

        return $activity;
    }

    private function calculateRiskLevel($data)
    {
        $riskLevel = DeveloperActivity::RISK_LOW;

        if ($data['activity_type'] === DeveloperActivity::ACTIVITY_COPY) {
            $riskLevel = DeveloperActivity::RISK_HIGH;
        } elseif ($data['activity_type'] === DeveloperActivity::ACTIVITY_UNAUTHORIZED_ACCESS) {
            $riskLevel = DeveloperActivity::RISK_HIGH;
        } elseif (!$this->checkDeviceAuthorization(
            $data['developer_id'],
            $data['device_id'],
            $data['mac_address'] ?? ''
        )) {
            $riskLevel = DeveloperActivity::RISK_HIGH;
        }

        return $riskLevel;
    }

    private function isSuspiciousActivity($data)
    {
        return $this->calculateRiskLevel($data) === DeveloperActivity::RISK_HIGH;
    }

    private function handleSuspiciousActivity(DeveloperActivity $activity)
    {
        // Send notification
        Notification::send(
            Developer::find($activity->developer_id),
            new SuspiciousActivityNotification($activity)
        );

        // Trigger encryption for unauthorized devices
        if (!$this->checkDeviceAuthorization(
            $activity->developer_id,
            $activity->device_id,
            $activity->metadata['mac_address'] ?? ''
        )) {
            $this->triggerRepositoryEncryption($activity);
        }
    }

    private function triggerRepositoryEncryption(DeveloperActivity $activity)
    {
        // Implement repository encryption logic
        // This would integrate with your encryption service
    }
}