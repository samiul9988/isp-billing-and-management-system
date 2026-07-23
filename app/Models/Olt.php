<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Olt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'ip_address',
        'port',
        'username',
        'password',
        'vendor',
        'model',
        'brand',
        'serial_number',
        'firmware_version',
        'protocol',
        'mode',
        'snmp_version',
        'snmp_community',
        'location',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'port' => 'integer',
        ];
    }

    public function onus(): HasMany
    {
        return $this->hasMany(Onu::class, 'olt_id');
    }
}
