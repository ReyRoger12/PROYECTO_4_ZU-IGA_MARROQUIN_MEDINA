<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'username', 'email', 'password', 'role', 'is_buyer', 'is_seller'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = [
        'role' => Role::Customer->value,
        'is_buyer' => false,
        'is_seller' => false,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'is_buyer' => 'boolean',
            'is_seller' => 'boolean',
        ];
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Sale::class, 'buyer_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'seller_id');
    }

    public function loginFingerprint(): string
    {
        return hash_hmac('sha256', $this->email.'|'.$this->getAuthPassword(), config('app.key'));
    }
}
