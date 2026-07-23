<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SmsConfiguration extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'gateway',
        'api_key',
        'api_secret',
        'sender_id',
        'api_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
