<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IpPool extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'start_ip',
        'end_ip',
        'subnet_mask',
        'gateway',
        'dns_primary',
        'dns_secondary',
        'status',
    ];
}
