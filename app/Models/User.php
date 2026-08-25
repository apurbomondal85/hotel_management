<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'phone',
        'avatar',
        'gender',
        'date_of_birth',
        'nid_or_passport',
        'address',
        'city',
        'country',
        'status',
        'created_by',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'last_login_at' => 'datetime',
        ];
    }

    // ---------- Relationships ----------

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ---------- Type helpers ----------

    public function isAdmin(): bool
    {
        return $this->user_type === 'admin';
    }

    public function isGuest(): bool
    {
        return $this->user_type === 'guest';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    // ---------- Query scopes ----------

    public function scopeAdmins($query)
    {
        return $query->where('user_type', 'admin');
    }

    public function scopeGuests($query)
    {
        return $query->where('user_type', 'guest');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
