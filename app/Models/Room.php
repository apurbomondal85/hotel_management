<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'room_category_id',
        'room_number',
        'floor',
        'price_override',
        'status',
        'description',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'price_override' => 'decimal:2',
        ];
    }

    // ---------- Relationships ----------

    public function category()
    {
        return $this->belongsTo(RoomCategory::class, 'room_category_id');
    }

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'room_amenity');
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(RoomImage::class)->where('is_primary', true);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_rooms')
            ->withPivot(['room_category_id', 'nightly_rate', 'nights', 'subtotal'])
            ->withTimestamps();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ---------- Helpers ----------

    /**
     * Effective nightly price: the room's own override if set, otherwise the category's base price.
     */
    public function getEffectivePriceAttribute(): float
    {
        return (float) ($this->price_override ?? $this->category?->base_price ?? 0);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    // ---------- Query scopes ----------

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeOfCategory($query, $categoryId)
    {
        return $query->where('room_category_id', $categoryId);
    }
}
