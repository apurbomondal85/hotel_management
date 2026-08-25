<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BookingStatusLog;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_CHECKED_OUT = 'checked_out';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_NO_SHOW = 'no_show';

    protected $fillable = [
        'booking_number', 'guest_id', 'guest_name', 'guest_email', 'guest_phone',
        'check_in_date', 'check_out_date', 'adults', 'children', 'rooms_count',
        'subtotal', 'tax_amount', 'discount_amount', 'total_amount', 'status',
        'payment_status', 'source', 'notes', 'created_by', 'checked_in_at',
        'checked_in_by', 'checked_out_at', 'checked_out_by', 'cancelled_at', 'cancelled_by',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'subtotal' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function guest() { return $this->belongsTo(User::class, 'guest_id'); }
    public function rooms() { return $this->belongsToMany(Room::class, 'booking_rooms')->withPivot(['room_category_id', 'nightly_rate', 'nights', 'subtotal'])->withTimestamps(); }
    public function statusLogs() { return $this->hasMany(BookingStatusLog::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
    public function checkedInBy() { return $this->belongsTo(User::class, 'checked_in_by'); }
    public function checkedOutBy() { return $this->belongsTo(User::class, 'checked_out_by'); }

    public function canCheckIn(): bool { return $this->status === self::STATUS_CONFIRMED; }
    public function canCheckOut(): bool { return $this->status === self::STATUS_CHECKED_IN; }
}
