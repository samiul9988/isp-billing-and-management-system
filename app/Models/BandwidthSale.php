<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BandwidthSale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'item_id',
        'invoice_no',
        'amount',
        'bandwidth_amount',
        'sale_date',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'sale_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(BandwidthSaleCustomer::class, 'customer_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(BandwidthItem::class, 'item_id');
    }
}
