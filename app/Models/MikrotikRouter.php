<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MikrotikRouter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'ip_address',
        'username',
        'password',
        'api_port',
        'ssh_port',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'api_port' => 'integer',
            'ssh_port' => 'integer',
        ];
    }

    public function packages(): HasMany
    {
        return $this->hasMany(Package::class, 'router_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MikrotikRouterLog::class, 'router_id');
    }
}
