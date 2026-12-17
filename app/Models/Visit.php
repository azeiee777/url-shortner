<?php

namespace App\Models;

use App\Support\Pii;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    // Define the table associated with the model (optional if the table name is the plural form of the model name)
    protected $table = 'visits';

    // Define the columns that are mass assignable
    protected $fillable = ['ip_address'];

    /** Counts a first visit without keeping the address itself: only its keyed hash is stored. */
    public static function remember(?string $ip): void
    {
        if ($index = Pii::ip($ip)) {
            static::firstOrCreate(['ip_address' => $index]);
        }
    }
}
