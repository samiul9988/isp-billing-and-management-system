<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BandwidthItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'unit',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BandwidthCategory::class, 'category_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(BandwidthPurchase::class, 'item_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(BandwidthSale::class, 'item_id');
    }
}
