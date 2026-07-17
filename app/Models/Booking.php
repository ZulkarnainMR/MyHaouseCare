<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'service_id',
        'package_id',
        'booking_date',
        'booking_time',
        'address',
        'contact_number',
        'special_request',
        'total_price',
        'status',
        'admin_notes',
        'approved_at',
        'completed_at',
        'cancelled_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'booking_time' => 'datetime:H:i',
        'total_price' => 'decimal:2',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // Relationships
    
    /**
     * Booking belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(Pengguna::class, 'user_id');
    }

    /**
     * Booking belongs to a service
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Booking belongs to a package
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    // Scopes
    
    /**
     * Scope untuk filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk pending bookings
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope untuk approved bookings
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope untuk completed bookings
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope untuk cancelled bookings
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope untuk bookings by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope untuk upcoming bookings (future dates)
     */
    public function scopeUpcoming($query)
    {
        return $query->where('booking_date', '>=', now()->toDateString())
                    ->whereIn('status', ['pending', 'approved', 'in_progress']);
    }

    /**
     * Scope untuk today's bookings
     */
    public function scopeToday($query)
    {
        return $query->whereDate('booking_date', today());
    }

    /**
     * Scope untuk this month's bookings
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('booking_date', now()->month)
                    ->whereYear('booking_date', now()->year);
    }

    // Accessors
    
    /**
     * Get formatted price with RM
     */
    public function getFormattedPriceAttribute()
    {
        return 'RM ' . number_format($this->total_price, 2);
    }

    /**
     * Get formatted booking date
     */
    public function getFormattedDateAttribute()
    {
        return $this->booking_date->format('d/m/Y');
    }

    /**
     * Get formatted booking time
     */
    public function getFormattedTimeAttribute()
    {
        return Carbon::parse($this->booking_time)->format('h:i A');
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'info',
            'in_progress' => 'primary',
            'completed' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Get status label in Malay
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'approved' => 'Diluluskan',
            'in_progress' => 'Sedang Berjalan',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default => 'Tidak Diketahui',
        };
    }

    /**
     * Check if booking can be edited
     */
    public function getCanEditAttribute()
    {
        return in_array($this->status, ['pending']);
    }

    /**
     * Check if booking can be cancelled
     */
    public function getCanCancelAttribute()
    {
        return in_array($this->status, ['pending', 'approved']);
    }

    // Methods
    
    /**
     * Approve booking
     */
    public function approve($adminNotes = null)
    {
        $this->update([
            'status' => 'approved',
            'approved_at' => now(),
            'admin_notes' => $adminNotes,
        ]);
    }

    /**
     * Reject booking
     */
    public function reject($adminNotes = null)
    {
        $this->update([
            'status' => 'rejected',
            'admin_notes' => $adminNotes,
        ]);
    }

    /**
     * Complete booking
     */
    public function complete($adminNotes = null)
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'admin_notes' => $adminNotes,
        ]);
    }

    /**
     * Cancel booking
     */
    public function cancel($adminNotes = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'admin_notes' => $adminNotes,
        ]);
    }

    /**
     * Set to in progress
     */
    public function setInProgress($adminNotes = null)
    {
        $this->update([
            'status' => 'in_progress',
            'admin_notes' => $adminNotes,
        ]);
    }
}