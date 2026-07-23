<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HotspotProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'rate_limit',
        'session_timeout',
        'idle_timeout',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'session_timeout' => 'integer',
            'idle_timeout' => 'integer',
        ];
    }

    public function hotspotUsers(): HasMany
    {
        return $this->hasMany(HotspotUser::class, 'profile_id');
    }

    public function voucherBatches(): HasMany
    {
        return $this->hasMany(HotspotVoucherBatch::class, 'profile_id');
    }
}
