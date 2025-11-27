<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
     protected $fillable = [
        'descripation',
        'title',
        'created_at',
        'status',
    ];
}
