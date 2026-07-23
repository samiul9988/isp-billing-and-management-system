<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HotspotVoucherBatch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'profile_id',
        'total_vouchers',
        'voucher_length',
        'prefix',
        'duration_value',
        'duration_unit',
        'price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_vouchers' => 'integer',
            'voucher_length' => 'integer',
            'duration_value' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(HotspotProfile::class, 'profile_id');
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(HotspotVoucher::class, 'batch_id');
    }
}
