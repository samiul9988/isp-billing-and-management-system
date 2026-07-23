<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HotspotVoucher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'batch_id',
        'code',
        'status',
        'sold_at',
        'used_at',
        'used_by',
    ];

    protected function casts(): array
    {
        return [
            'sold_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(HotspotVoucherBatch::class, 'batch_id');
    }

    public function usedBy(): BelongsTo
    {
        return $this->belongsTo(HotspotUser::class, 'used_by');
    }

    public function activeSessions(): HasMany
    {
        return $this->hasMany(HotspotActiveSession::class, 'voucher_id');
    }
}
