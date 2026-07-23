<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'address',
        'service_interest',
        'source',
        'campaign_source',
        'status',
        'priority',
        'interest_level',
        'lead_score',
        'first_contacted_at',
        'last_contacted_at',
        'follow_up_required',
        'follow_up_count',
        'estimated_close_date',
        'feedback',
        'internal_notes',
        'assigned_to',
    ];

    protected function casts(): array
    {
        return [
            'lead_score' => 'integer',
            'first_contacted_at' => 'datetime',
            'last_contacted_at' => 'datetime',
            'follow_up_required' => 'boolean',
            'follow_up_count' => 'integer',
            'estimated_close_date' => 'date',
        ];
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }
}
