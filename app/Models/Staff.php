<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    protected $primaryKey = 'staff_id';

    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',   // optional
        'last_name',
        'role',
        'email',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryHeaders(): HasMany
    {
        return $this->hasMany(DeliveryHeader::class, 'staff_id', 'staff_id');
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'staff_id', 'staff_id');
    }

    // ── Accessors ──────────────────────────────────────────────────

    /** Returns "First M. Last" or "First Last" if no middle name */
    public function getFullNameAttribute(): string
    {
        if ($this->middle_name) {
            return "{$this->first_name} {$this->middle_name} {$this->last_name}";
        }
        return "{$this->first_name} {$this->last_name}";
    }

    /** Returns "First M." initial format */
    public function getDisplayNameAttribute(): string
    {
        if ($this->middle_name) {
            $initial = strtoupper(substr($this->middle_name, 0, 1)) . '.';
            return "{$this->first_name} {$initial} {$this->last_name}";
        }
        return "{$this->first_name} {$this->last_name}";
    }
}
