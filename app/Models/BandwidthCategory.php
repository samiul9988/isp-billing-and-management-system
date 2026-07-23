<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BandwidthCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'status',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(BandwidthItem::class, 'category_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(BandwidthPurchase::class, 'category_id');
    }
}
