<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RoomCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'base_price',
        'capacity_adults',
        'capacity_children',
        'size_sqft',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'capacity_adults' => 'integer',
            'capacity_children' => 'integer',
            'size_sqft' => 'integer',
        ];
    }

    // ---------- Relationships ----------

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ---------- Helpers ----------

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    // ---------- Query scopes ----------

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
