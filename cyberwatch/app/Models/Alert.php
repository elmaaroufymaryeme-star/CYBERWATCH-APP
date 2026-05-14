<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'severity',
        'description',
        'source_ip',
        'resolved',
        'occurred_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'resolved' => 'boolean',
    ];
}