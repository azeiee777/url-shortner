<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UnsafeUrl extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'url',
        'reason',
        'source',
        'status',
        'ip_address',
        'user_agent'
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
