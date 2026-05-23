<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'image', 'discount_percent', 'valid_from', 'valid_to'];

    protected $casts = [
        'valid_from' => 'date',
        'valid_to' => 'date',
    ];
}