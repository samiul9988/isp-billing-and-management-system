<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ticket_no',
        'customer_id',
        'complain_type_id',
        'pop_id',
        'area_id',
        'assigned_to',
        'priority',
        'status',
        'issues',
        'actual_work',
        'percentage',
        'note',
        'ticket_for',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function complainType(): BelongsTo
    {
        return $this->belongsTo(TicketComplainType::class, 'complain_type_id');
    }

    public function pop(): BelongsTo
    {
        return $this->belongsTo(PopBranch::class, 'pop_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(PopArea::class, 'area_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }
}
