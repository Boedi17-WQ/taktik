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
        'price',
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

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
