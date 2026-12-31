<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GreetingCardReport extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['greeting_card_id', 'reason', 'details', 'ip_index', 'created_at'];
}
