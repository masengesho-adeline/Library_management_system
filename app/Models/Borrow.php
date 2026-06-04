<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Borrow extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'renewal_count',
        'renewed_at',
        'notes',
        'processed_by',
    ];

    protected function casts(): array
    {
        return [
            'borrow_date' => 'date',
            'due_date' => 'date',
            'return_date' => 'date',
            'renewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['active', 'overdue']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')->orWhere(function ($q) {
            $q->where('status', 'active')->where('due_date', '<', now());
        });
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
    }

    public function scopeLost($query)
    {
        return $query->where('status', 'lost');
    }

    public function getDaysOverdueAttribute(): int
    {
        if ($this->return_date) {
            return max(0, $this->return_date->diffInDays($this->due_date));
        }

        return max(0, now()->diffInDays($this->due_date));
    }

    public function getFineAmountAttribute(): float
    {
        if ($this->status === 'lost') {
            return 5000;
        }

        return $this->daysOverdue * 50;
    }

    public function canRenew(): bool
    {
        return $this->status === 'active'
            && $this->renewal_count < 1
            && ! $this->book->activeReservations()->exists();
    }
}
