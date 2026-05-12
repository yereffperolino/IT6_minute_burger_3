<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $primaryKey = 'supplier_id';

    protected $fillable = [
        'first_name',
        'middle_name',   // optional
        'last_name',
        'email',
        'phone_number',
        'address',
        'city',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function deliveryHeaders(): HasMany
    {
        return $this->hasMany(DeliveryHeader::class, 'supplier_id', 'supplier_id');
    }

    // ── Accessors ──────────────────────────────────────────────────

    /** Full name: "First M. Last" or "First Last" */
    public function getFullNameAttribute(): string
    {
        if ($this->middle_name) {
            $initial = strtoupper(substr($this->middle_name, 0, 1)) . '.';
            return "{$this->first_name} {$initial} {$this->last_name}";
        }
        return "{$this->first_name} {$this->last_name}";
    }

    /** Full address: "Address, City" */
    public function getFullAddressAttribute(): string
    {
        return collect([$this->address, $this->city])
            ->filter()
            ->implode(', ');
    }
}
