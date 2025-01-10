<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    // Define the table associated with the model (optional if the table name is the plural form of the model name)
    protected $table = 'visits';

    // Define the columns that are mass assignable
    protected $fillable = ['ip_address'];

    // Optional: If you don't want the 'created_at' and 'updated_at' timestamps to be handled automatically, you can disable it
    public $timestamps = true;
}
