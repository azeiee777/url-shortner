<?php

namespace App\Models;

use App\Casts\EncryptedString;
use App\Support\Pii;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinkClick extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'link_clicks';

    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'link_id',
        'viewer_user_id',
        'destination_url',
        'ip_address',
        'ip_index',
        'user_agent',
        'referrer',
        'country',
        'city',
        'os',
        'browser',
        'device',
    ];

    protected $casts = ['ip_address' => EncryptedString::class];

    protected $hidden = ['ip_index'];

    protected static function booted(): void
    {
        static::saving(function (LinkClick $click) {
            if ($click->isDirty('ip_address')) {
                $click->ip_index = Pii::ip($click->ip_address);
            }
        });
    }

    /**
     * Get the link that owns the click.
     */
    public function link()
    {
        return $this->belongsTo(Link::class);
    }
}
