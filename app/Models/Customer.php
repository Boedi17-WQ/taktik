<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
        ];
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function pendingSales()
    {
        return $this->hasMany(Sale::class)->where('payment_status', 'Pending');
    }

    public function getTotalDebtAttribute(): float
    {
        return (float) $this->pendingSales->sum(fn ($sale) => $sale->remaining_debt);
    }
}
