<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeveloperActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'developer_id',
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

    public function developer()
    {
        return $this->belongsTo(Developer::class);
    }
}