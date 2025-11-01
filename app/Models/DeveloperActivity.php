<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeveloperActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'developer_id',
        'repository_id',
        'activity_type',
        'description',
        'ip_address',
        'device_id',
        'risk_level',
        'is_suspicious',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_suspicious' => 'boolean'
    ];

    const ACTIVITY_CLONE = 'clone';
    const ACTIVITY_PULL = 'pull';
    const ACTIVITY_PUSH = 'push';
    const ACTIVITY_COPY = 'copy';
    const ACTIVITY_UNAUTHORIZED_ACCESS = 'unauthorized_access';

    const RISK_LOW = 'low';
    const RISK_MEDIUM = 'medium';
    const RISK_HIGH = 'high';

    public function developer()
    {
        return $this->belongsTo(Developer::class);
    }

    public function repository()
    {
        return $this->belongsTo(Repository::class);
    }
}