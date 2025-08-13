<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationDetail extends Model
{
    protected $fillable = ['name','address','contact_numbers','email','map_embed_url'];
}
