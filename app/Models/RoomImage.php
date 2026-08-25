<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class RoomImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'path',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // ---------- Relationships ----------

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // ---------- Accessors ----------

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
