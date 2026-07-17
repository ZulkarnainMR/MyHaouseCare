<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $table = 'packages';

    protected $fillable = [
        'service_id',
        'package_name',
        'package_title',
        'price',
        'description',
        'duration',
        'features',
        'status', // TUKAR 'is_active' kepada 'status'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array', 
        // Padam casts 'is_active' kerana kita guna 'status' (string)
    ];

    // Relationships
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Scopes - Kemaskini mengikut kolum 'status'
    public function scopeActive($query)
    {
        // Ubah kepada status = 'active'
        return $query->where('status', 'active');
    }

    public function scopeByService($query, $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    public function scopeOrderByPackage($query)
    {
        return $query->orderByRaw("FIELD(package_name, 'A', 'B', 'C', 'D')");
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return 'RM ' . number_format($this->price, 2);
    }

    public function getFullNameAttribute()
    {
        return "Package {$this->package_name} - {$this->package_title}";
    }
}