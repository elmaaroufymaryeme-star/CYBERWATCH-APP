<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsefulSite extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'url', 'description', 'category', 'tags'];
    protected $casts = ['tags' => 'array'];
}