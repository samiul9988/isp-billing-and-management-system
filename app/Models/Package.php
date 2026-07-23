<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'router_id',
        'bandwidth_speed',
        'upload_speed',
        'download_speed',
        'price',
        'vat',
        'validity_days',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'vat' => 'decimal:2',
            'validity_days' => 'integer',
        ];
    }

    public function router(): BelongsTo
    {
        return $this->belongsTo(MikrotikRouter::class, 'router_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }
}
