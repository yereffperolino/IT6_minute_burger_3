<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'product_name',
        'category',
        'unit_type',
        'min_stock_level',
        'total_quantity',
    ];


    public function deliveryDetails(): HasMany
    {
        return $this->hasMany(DeliveryDetail::class, 'product_id', 'product_id');
    }

    public function activeBatches(): HasMany
    {
        return $this->hasMany(DeliveryDetail::class, 'product_id', 'product_id')
                    ->where('remaining_stock', '>', 0)
                    ->orderBy('expiration_date')
                    ->orderBy('created_at');
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'product_id', 'product_id');
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->total_quantity <= $this->min_stock_level;
    }

    public function recalculateTotalQuantity(): void
    {
        $this->total_quantity = $this->deliveryDetails()->sum('remaining_stock');
        $this->save();
    }
}
