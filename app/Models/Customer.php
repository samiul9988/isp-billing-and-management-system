<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'username',
        'fullname',
        'phone',
        'email',
        'nid',
        'address',
        'lat',
        'lng',
        'pop_id',
        'area_id',
        'sub_area_id',
        'package_id',
        'connection_type',
        'billing_type',
        'billing_cycle',
        'amount',
        'con_charge',
        'liabilities',
        'auto_recharge',
        'status',
        'expires_at',
        'connected_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:8',
            'lng' => 'decimal:8',
            'amount' => 'decimal:2',
            'con_charge' => 'decimal:2',
            'liabilities' => 'decimal:2',
            'auto_recharge' => 'boolean',
            'expires_at' => 'date',
            'connected_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pop(): BelongsTo
    {
        return $this->belongsTo(PopBranch::class, 'pop_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(PopArea::class, 'area_id');
    }

    public function subArea(): BelongsTo
    {
        return $this->belongsTo(PopSubArea::class, 'sub_area_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(CustomerDevice::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CustomerDocument::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function creditRecharges(): HasMany
    {
        return $this->hasMany(CreditRecharge::class);
    }

    public function graceRecharges(): HasMany
    {
        return $this->hasMany(GraceRecharge::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(CustomerLog::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function hotspotUsers(): HasMany
    {
        return $this->hasMany(HotspotUser::class);
    }

    public function onus(): HasMany
    {
        return $this->hasMany(Onu::class);
    }
}
