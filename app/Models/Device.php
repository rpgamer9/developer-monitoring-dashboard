<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'developer_id',
        'device_id',
        'device_name',
        'mac_address',
        'ip_address',
        'is_approved',
        'last_seen'
    ];

    public function developer()
    {
        return $this->belongsTo(Developer::class);
    }
}