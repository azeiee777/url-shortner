<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    use HasFactory, \App\Models\Concerns\RecoverableDeletion;

    protected $fillable = ['url', 'shortened_url', 'user_id', 'expires_at', 'password_hash', 'campaign', 'direct'];

    protected $hidden = ['password_hash'];

    protected $casts = ['expires_at' => 'datetime', 'direct' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
