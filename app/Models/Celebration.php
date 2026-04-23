<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Celebration extends Model
{
    protected $fillable = ['slug', 'name', 'class_name', 'score', 'photo_path'];
}
