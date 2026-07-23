<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PopArea extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pop_id',
        'name',
        'code',
        'status',
    ];

    public function pop(): BelongsTo
    {
        return $this->belongsTo(PopBranch::class, 'pop_id');
    }

    public function subAreas(): HasMany
    {
        return $this->hasMany(PopSubArea::class, 'area_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'area_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'area_id');
    }
}
