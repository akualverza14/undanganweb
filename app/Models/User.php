<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'no_whatsapp', 'password', 'role', 'kuota', 'status',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'status' => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }

    public function quotaHistories()
    {
        return $this->hasMany(QuotaHistory::class);
    }

    public function topUps()
{
    return $this->hasMany(TopUp::class);
}

public function balanceHistories()
{
    return $this->hasMany(BalanceHistory::class);
}
}
