<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title', 'body', 'start_at', 'end_at', 'is_active', 'created_by'];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('start_at', '<=', now())
                     ->where(function ($q) {
                         $q->whereNull('end_at')->orWhere('end_at', '>=', now());
                     });
    }
}