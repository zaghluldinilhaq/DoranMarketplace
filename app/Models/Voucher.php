<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_purchase',
        'quota',
        'start_at',
        'end_at',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'min_purchase' => 'integer',
            'quota' => 'integer',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    public function isValidForSubtotal(int $subtotal): bool
    {
        $now = now();
        if ($this->quota <= 0) {
            return false;
        }
        if ($this->start_at && $now->lt($this->start_at)) {
            return false;
        }
        if ($this->end_at && $now->gt($this->end_at)) {
            return false;
        }

        return $subtotal >= $this->min_purchase;
    }

    public function calculateDiscount(int $subtotal): int
    {
        if (! $this->isValidForSubtotal($subtotal)) {
            return 0;
        }

        if ($this->type === 'persen') {
            $discount = (int) floor($subtotal * ($this->value / 100));

            return min($discount, $subtotal);
        }

        return min($this->value, $subtotal);
    }
}
