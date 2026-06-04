<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'preferences' => 'array',
            'last_login_at' => 'datetime',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function borrows(): HasMany
    {
        return $this->hasMany(Borrow::class);
    }

    public function activeBorrows(): HasMany
    {
        return $this->hasMany(Borrow::class)->whereIn('status', ['active', 'overdue']);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function pendingFines(): HasMany
    {
        return $this->hasMany(Fine::class)->where('status', 'pending');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges')->withPivot('earned_at')->withTimestamps();
    }

    public function challenges(): BelongsToMany
    {
        return $this->belongsToMany(Challenge::class, 'user_challenges')->withPivot('progress', 'completed_at')->withTimestamps();
    }

    public function clubs(): BelongsToMany
    {
        return $this->belongsToMany(BookClub::class, 'club_members')->withPivot('role', 'joined_at')->withTimestamps();
    }

    public function notificationPreferences(): HasOne
    {
        return $this->hasOne(NotificationPreference::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isLibrarian(): bool
    {
        return $this->hasRole('librarian');
    }

    public function isClient(): bool
    {
        return $this->hasRole('client');
    }

    public function isParent(): bool
    {
        return $this->hasRole('parent');
    }

    public function canBorrow(): bool
    {
        if ($this->hasRole(['admin', 'librarian'])) {
            return true;
        }

        $activeBorrows = $this->activeBorrows()->count();
        $maxBorrows = match ($this->getRoleNames()->first()) {
            'client' => 5,
            default => 3,
        };

        if ($activeBorrows >= $maxBorrows) {
            return false;
        }

        $pendingFinesAmount = $this->pendingFines()->sum('amount') - $this->pendingFines()->sum('paid_amount');
        if ($pendingFinesAmount > 500) {
            return false;
        }

        return true;
    }

    public function getTotalBorrowsAttribute(): int
    {
        return $this->borrows()->count();
    }

    public function getCurrentBorrowsAttribute(): int
    {
        return $this->activeBorrows()->count();
    }

    public function getTotalFinesAttribute(): float
    {
        return (float) $this->fines()->sum('amount');
    }

    public function getUnpaidFinesAttribute(): float
    {
        return (float) $this->fines()->where('status', 'pending')
            ->selectRaw('SUM(amount - paid_amount) as total')
            ->value('total') ?? 0;
    }
}
