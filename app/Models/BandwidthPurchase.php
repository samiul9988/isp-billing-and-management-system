<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BandwidthPurchase extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'upstream_id',
        'item_id',
        'category_id',
        'invoice_no',
        'amount',
        'bandwidth_amount',
        'purchase_date',
        'expiry_date',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'purchase_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function upstream(): BelongsTo
    {
        return $this->belongsTo(BandwidthUpstream::class, 'upstream_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(BandwidthItem::class, 'item_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BandwidthCategory::class, 'category_id');
    }
}
