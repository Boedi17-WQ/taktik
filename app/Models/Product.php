<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'unit',
        'price',
        'cost_price',
        'stock',
        'minimum_stock',
        'description',
        'is_active',
        'verification_status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'stock' => 'integer',
            'minimum_stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getIsVerifiedAttribute(): bool
    {
        return $this->verification_status === 'VERIFIED';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'OUT OF STOCK';
        }

        if ($this->stock <= $this->minimum_stock) {
            return 'LOW STOCK';
        }

        return 'AVAILABLE';
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->price <= 0) {
            return 0.0;
        }

        $cost = (float) ($this->cost_price ?? 0);

        return round((($this->price - $cost) / $this->price) * 100, 1);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function units()
    {
        return $this->hasMany(ProductUnit::class)->orderBy('conversion_factor');
    }

    /**
     * Get list of all available selling units (base unit + wholesale units).
     */
    public function getAvailableUnitsAttribute()
    {
        $base = collect([[
            'id' => null,
            'unit_name' => $this->unit ?: 'Pcs',
            'conversion_factor' => 1,
            'price' => (float) $this->price,
            'cost_price' => (float) ($this->cost_price ?? 0),
            'profit_margin' => $this->profit_margin,
            'is_base' => true,
        ]]);

        $wholesale = $this->units->map(fn ($u) => [
            'id' => $u->id,
            'unit_name' => $u->unit_name,
            'conversion_factor' => (int) $u->conversion_factor,
            'price' => (float) $u->price,
            'cost_price' => (float) ($u->cost_price ?? 0),
            'profit_margin' => $u->profit_margin,
            'is_base' => false,
        ]);

        return $base->concat($wholesale);
    }

    /**
     * Human-friendly stock breakdown for Toko Sembako (e.g. 100 bungkus => 2 Dus + 20 Bungkus).
     */
    public function getStockBreakdownAttribute(): string
    {
        $baseUnit = $this->unit ?: 'Pcs';
        $stock = (int) $this->stock;

        // Find largest wholesale unit
        $largestUnit = $this->units->sortByDesc('conversion_factor')->first();
        if (! $largestUnit || $largestUnit->conversion_factor <= 1) {
            return "{$stock} {$baseUnit}";
        }

        $factor = (int) $largestUnit->conversion_factor;
        $majorCount = intdiv($stock, $factor);
        $remainder = $stock % $factor;

        if ($majorCount > 0 && $remainder > 0) {
            return "{$stock} {$baseUnit} ({$majorCount} {$largestUnit->unit_name} + {$remainder} {$baseUnit})";
        } elseif ($majorCount > 0 && $remainder === 0) {
            return "{$stock} {$baseUnit} (Tepat {$majorCount} {$largestUnit->unit_name})";
        }

        return "{$stock} {$baseUnit}";
    }
}
