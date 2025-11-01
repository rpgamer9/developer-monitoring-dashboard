<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'gitlab_user_id',
        'is_active',
        'last_activity'
    ];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function activities()
    {
        return $this->hasMany(DeveloperActivity::class);
    }

    public function repositories()
    {
        return $this->hasMany(Repository::class);
    }
}