<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'store_name', 'currency_symbol', 'locale'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function displayStoreName(): string
    {
        return filled($this->store_name) ? $this->store_name : $this->name."'s Store";
    }

    public function currencySymbol(): string
    {
        return filled($this->currency_symbol) ? $this->currency_symbol : '$';
    }

    public function formatMoney(float|int|string $amount): string
    {
        $numeric = (float) $amount;
        $symbol = $this->currencySymbol();

        if ($symbol === 'Rp') {
            return 'Rp '.number_format($numeric, 0, ',', '.');
        }

        return $symbol.number_format($numeric, 2, '.', ',');
    }
}
