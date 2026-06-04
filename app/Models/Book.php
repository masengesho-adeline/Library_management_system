<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'publisher',
        'published_year',
        'category_id',
        'description',
        'cover_image',
        'quantity',
        'available_quantity',
        'location',
        'language',
        'pages',
        'qr_code',
        'isbn_13',
        'open_library_key',
        'status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'quantity' => 'integer',
            'available_quantity' => 'integer',
            'pages' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function borrows(): HasMany
    {
        return $this->hasMany(Borrow::class);
    }

    public function activeBorrows(): HasMany
    {
        return $this->hasMany(Borrow::class)->whereIn('status', ['active', 'overdue']);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function activeReservations(): HasMany
    {
        return $this->hasMany(Reservation::class)->where('status', 'active');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wishlistedBy(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('available_quantity', '>', 0)->where('status', 'available');
    }

    public function scopePopular($query)
    {
        return $query->withCount('borrows')->orderBy('borrows_count', 'desc');
    }

    public function getAverageRatingAttribute(): float
    {
        return (float) $this->reviews()->avg('rating') ?? 0;
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->available_quantity > 0 && $this->status === 'available';
    }

    public function decrementAvailable(): void
    {
        if ($this->available_quantity > 0) {
            $this->decrement('available_quantity');
        }
    }

    public function incrementAvailable(): void
    {
        if ($this->available_quantity < $this->quantity) {
            $this->increment('available_quantity');
        }
    }
}
