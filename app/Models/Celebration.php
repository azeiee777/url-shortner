<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Celebration extends Model
{
    use \App\Models\Concerns\RecoverableDeletion;
    protected $fillable = ['user_id', 'slug', 'name', 'class_name', 'score', 'photo_path'];
}
