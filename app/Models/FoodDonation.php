<?php

// app/Models/FoodDonation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class FoodDonation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'title',
        'provider_name',
        'quantity',
        'status',
        'image_url',
        'expiry_time',
        'location',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'expiry_time' => 'datetime',
            'quantity' => 'integer',
        ];
    }

    /**
     * Get the user that owns the donation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include available donations.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'Available');
    }

    /**
     * Scope a query to only include in transit donations.
     */
    public function scopeInTransit($query)
    {
        return $query->where('status', 'In Transit');
    }

    /**
     * Scope a query to only include distributed donations.
     */
    public function scopeDistributed($query)
    {
        return $query->where('status', 'Distributed');
    }

    /**
     * Check if donation is expired.
     */
    public function isExpired(): bool
    {
        return Carbon::now()->isAfter($this->expiry_time);
    }

    /**
     * Get time remaining until expiry.
     */
    public function timeRemaining(): string
    {
        if ($this->isExpired()) {
            return 'Kadaluarsa';
        }
        
        return $this->expiry_time->diffForHumans();
    }
}
