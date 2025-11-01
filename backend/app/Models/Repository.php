<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repository extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'gitlab_project_id',
        'description',
        'is_private',
        'encryption_key'
    ];

    protected $casts = [
        'is_private' => 'boolean'
    ];

    public function activities()
    {
        return $this->hasMany(DeveloperActivity::class);
    }

    public function developers()
    {
        return $this->belongsToMany(Developer::class, 'repository_access')
            ->withTimestamps();
    }
}