<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GraceRecharge extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'days',
        'expiry_date',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'days' => 'integer',
            'expiry_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
