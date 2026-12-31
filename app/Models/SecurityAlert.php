<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecurityAlert extends Model
{
    public const TYPES = [
        'risky_link' => 'Suspicious link',
        'unsafe_destination' => 'Destination flagged unsafe',
        'visitor_report' => 'Reported by visitors',
        'card_report' => 'Greeting card reported',
        'click_spike' => 'Sudden click spike',
        'login_attack' => 'Sign-in attack',
    ];

    protected $fillable = ['type', 'severity', 'score', 'status', 'link_id', 'user_id', 'host', 'summary', 'reasons', 'occurrences',
        'last_seen_at', 'notified_at', 'resolved_at', 'resolved_by', 'resolution'];

    protected $casts = ['reasons' => 'array', 'last_seen_at' => 'datetime', 'notified_at' => 'datetime', 'resolved_at' => 'datetime'];

    public function link()
    {
        return $this->belongsTo(Link::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function label(): string
    {
        return self::TYPES[$this->type] ?? ucfirst(str_replace('_', ' ', $this->type));
    }
}
