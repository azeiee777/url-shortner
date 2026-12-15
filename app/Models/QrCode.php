<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    use HasFactory, \App\Models\Concerns\RecoverableDeletion;

    protected $fillable = ['user_id', 'link_id', 'url', 'preset'];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
