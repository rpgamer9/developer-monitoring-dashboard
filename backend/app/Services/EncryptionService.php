<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Log;

class EncryptionService
{
    private $key;

    public function __construct()
    {
        $this->key = config('app.encryption_key');
    }

    public function encryptRepository($repositoryPath, $deviceId = null)
    {
        try {
            // Simulate file encryption (in real implementation, encrypt actual files)
            $encryptionKey = $this->generateEncryptionKey($deviceId);
            $encryptedData = [
                'original_path' => $repositoryPath,
                'encryption_key' => $encryptionKey,
                'encrypted_at' => now()->toISOString(),
                'device_id' => $deviceId
            ];

            // Log encryption event
            Log::info("Repository encrypted: {$repositoryPath}", $encryptedData);

            return [
                'success' => true,
                'encryption_key' => $encryptionKey,
                'message' => 'Repository encrypted successfully'
            ];

        } catch (\Exception $e) {
            Log::error('Encryption failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Encryption failed: ' . $e->getMessage()
            ];
        }
    }

    public function decryptRepository($repositoryPath, $deviceId)
    {
        try {
            // Check if device is authorized to decrypt
            if (!$this->isDeviceAuthorized($deviceId)) {
                throw new \Exception('Device not authorized for decryption');
            }

            // Simulate decryption
            $decryptionKey = $this->generateEncryptionKey($deviceId);
            
            Log::info("Repository decrypted: {$repositoryPath}", [
                'device_id' => $deviceId,
                'decrypted_at' => now()->toISOString()
            ]);

            return [
                'success' => true,
                'message' => 'Repository decrypted successfully'
            ];

        } catch (\Exception $e) {
            Log::error('Decryption failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Decryption failed: ' . $e->getMessage()
            ];
        }
    }

    public function encryptData($data, $deviceId = null)
    {
        try {
            return Crypt::encrypt($data);
        } catch (\Exception $e) {
            Log::error('Data encryption failed: ' . $e->getMessage());
            return null;
        }
    }

    public function decryptData($encryptedData, $deviceId = null)
    {
        try {
            return Crypt::decrypt($encryptedData);
        } catch (DecryptException $e) {
            Log::error('Data decryption failed: ' . $e->getMessage());
            return null;
        }
    }

    private function generateEncryptionKey($deviceId = null)
    {
        $baseKey = config('app.key');
        $devicePart = $deviceId ? substr(md5($deviceId), 0, 16) : 'default';
        
        return hash('sha256', $baseKey . $devicePart);
    }

    private function isDeviceAuthorized($deviceId)
    {
        // Check if device is approved in the system
        $device = \App\Models\Device::where('device_id', $deviceId)
            ->where('is_approved', true)
            ->first();

        return $device !== null;
    }

    public function triggerAutoEncryption($activity)
    {
        // Auto-encrypt if unauthorized device detected
        if ($activity['is_suspicious'] && $activity['risk_level'] === 'high') {
            $repositoryPath = $activity['metadata']['repository'] ?? 'unknown';
            $deviceId = $activity['device_id'];
            
            $result = $this->encryptRepository($repositoryPath, $deviceId);
            
            if ($result['success']) {
                // Notify about auto-encryption
                $slackService = app(SlackService::class);
                $slackService->sendSecurityAlert([
                    'developer_name' => 'System',
                    'activity_type' => 'auto_encryption',
                    'description' => "Auto-encrypted repository due to unauthorized access",
                    'risk_level' => 'high',
                    'ip_address' => $activity['ip_address'],
                    'metadata' => $result
                ]);
            }
            
            return $result;
        }
        
        return ['success' => false, 'message' => 'No encryption triggered'];
    }
}