<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services;

class Project extends Model
{
    protected $fillable = ['title', 'description', 'manager_id'];
    public function summaries()
    {
        return $this->hasMany(\App\Models\Summary::class);
    }

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function architects()
    {
        return $this->belongsToMany(User::class, 'project_user', 'project_id', 'user_id');
    }
}