<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $table = 'about_us';
    protected $fillable = ['title', 'heading', 'description', 'image_path'];

}
