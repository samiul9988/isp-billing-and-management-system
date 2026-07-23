<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PopTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pop_id',
        'amount',
        'type',
        'description',
        'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function pop(): BelongsTo
    {
        return $this->belongsTo(PopBranch::class, 'pop_id');
    }
}
