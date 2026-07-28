<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebVisitor extends Model
{
    protected $fillable = [
        'ip_address',
        'user_agent',
        'visited_date',
        'hits',
    ];
}
