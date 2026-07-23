<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HotspotUser extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'profile_id',
        'customer_id',
        'username',
        'password',
        'email',
        'phone',
        'mac_address',
        'ip_address',
        'uptime_limit',
        'data_limit',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(HotspotProfile::class, 'profile_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function activeSessions(): HasMany
    {
        return $this->hasMany(HotspotActiveSession::class, 'user_id');
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(HotspotVoucher::class, 'used_by');
    }
}
