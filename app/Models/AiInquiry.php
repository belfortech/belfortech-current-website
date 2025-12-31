<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'hash',
        'question',
        'answer',
        'source',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}

