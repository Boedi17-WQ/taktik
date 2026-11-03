<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'user_id',
        'sale_date',
        'subtotal',
        'discount',
        'total_amount',
        'paid_amount',
        'change_amount',
        'payment_status',
        'payment_method',
    ];

    protected function casts(): array
    {
        return [
            'sale_date' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class)->withDefault([
            'name' => 'Pelanggan Umum',
            'phone' => '-',
            'email' => null,
            'address' => '-',
        ]);
    }

    public function getTotalProfitAttribute(): float
    {
        return (float) $this->saleDetails->sum('profit');
    }

    public function getRemainingDebtAttribute(): float
    {
        return max(0, (float) $this->total_amount - (float) $this->paid_amount);
    }

    public function scopePendingKasbon($query)
    {
        return $query->where('payment_status', 'Pending');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function debtPayments(): HasMany
    {
        return $this->hasMany(DebtPayment::class)->latest('payment_date');
    }
}
