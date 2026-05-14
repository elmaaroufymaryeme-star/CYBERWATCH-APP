<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThreatActor extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'country', 'description', 'malware_used', 'techniques', 'targets', 'status'];
    protected $casts = [
        'malware_used' => 'array',
        'techniques' => 'array',
        'targets' => 'array'
    ];
}