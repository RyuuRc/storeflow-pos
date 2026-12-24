<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'category_id', 'name', 'sku', 'price', 'stock', 'low_stock_threshold', 'description', 'is_active'])]
class Product extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'low_stock_threshold' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function isAvailableForSale(): bool
    {
        return $this->is_active && $this->stock > 0;
    }

    public function stockStatus(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        if ($this->stock <= 0) {
            return 'out_of_stock';
        }

        if ($this->stock <= $this->low_stock_threshold) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function stockStatusLabel(): string
    {
        return match ($this->stockStatus()) {
            'inactive' => __('Inactive'),
            'out_of_stock' => __('Out of Stock'),
            'low_stock' => __('Low Stock'),
            default => __('In Stock'),
        };
    }

    public function stockStatusBadgeClass(): string
    {
        return match ($this->stockStatus()) {
            'inactive' => 'text-bg-secondary',
            'out_of_stock' => 'text-bg-danger',
            'low_stock' => 'text-bg-warning',
            default => 'text-bg-success',
        };
    }

    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    public function scopeAvailableForPos(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'low_stock_threshold');
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('stock', '<=', 0);
    }
}
