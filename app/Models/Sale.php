<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'invoice_number', 'sold_at', 'subtotal', 'discount', 'total', 'payment_method', 'amount_paid', 'change_amount', 'notes'])]
class Sale extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sold_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'change_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'card' => __('Card'),
            'digital' => __('QR / E-Wallet'),
            default => __('Cash'),
        };
    }

    public function paymentMethodBadgeClass(): string
    {
        return match ($this->payment_method) {
            'card' => 'text-bg-primary',
            'digital' => 'text-bg-info',
            default => 'text-bg-secondary',
        };
    }

    public static function nextInvoiceNumberFor(User $user): string
    {
        $sequence = static::query()->ownedBy($user)->count() + 1;

        return 'INV-'.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
    }
}
