<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Click extends Model
{
    public $timestamps = false;
    protected $fillable = ['link_id', 'ip_address', 'clicked_at'];
}
