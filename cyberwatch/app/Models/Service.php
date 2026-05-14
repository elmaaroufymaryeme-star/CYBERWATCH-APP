<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'last_check',
    ];

    protected $casts = [
        'last_check' => 'datetime',
    ];
}