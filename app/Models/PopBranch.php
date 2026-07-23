<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PopBranch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'address',
        'description',
        'status',
    ];

    public function areas(): HasMany
    {
        return $this->hasMany(PopArea::class, 'pop_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PopTransaction::class, 'pop_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'pop_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'pop_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'pop_id');
    }
}
