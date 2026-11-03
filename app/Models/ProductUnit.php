<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'unit_name',
        'conversion_factor',
        'price',
        'cost_price',
    ];

    protected function casts(): array
    {
        return [
            'conversion_factor' => 'integer',
            'price' => 'decimal:2',
            'cost_price' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function getProfitPerUnitAttribute(): float
    {
        $cost = (float) ($this->cost_price ?? 0);

        return (float) ($this->price - $cost);
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->price <= 0) {
            return 0.0;
        }

        $cost = (float) ($this->cost_price ?? 0);

        return round((($this->price - $cost) / $this->price) * 100, 1);
    }

    /**
     * Calculates customer savings compared to purchasing individual base units.
     */
    public function getWholesaleSavingsAttribute(): float
    {
        if (! $this->product) {
            return 0.0;
        }

        $baseTotal = (float) $this->product->price * $this->conversion_factor;

        return max(0, $baseTotal - (float) $this->price);
    }
}
