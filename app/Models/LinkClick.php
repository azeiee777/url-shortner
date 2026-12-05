<?php

namespace App\Models;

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
        'viewer_user_id',
        'ip_address',
        'user_agent',
        'referrer',
        'country',
        'city',
        'os',
        'browser',
        'device',
    ];

    /**
     * Get the link that owns the click.
     */
    public function link()
    {
        return $this->belongsTo(Link::class);
    }
}
