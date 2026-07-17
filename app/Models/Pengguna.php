<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'pengguna';

    protected $fillable = [
        'fullname',
        'email',
        'password',
        'userlevel',
        'no_tel',
        'alamat',
    ];

   


    

    public $timestamps = true;



    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    



    public function scopeUsers($query)
    {
        return $query->where('userlevel', 'user');
    }



    public function scopeAdmins($query)
    {
        return $query->where('userlevel', 'admin');
    }

   


    public function getIsAdminAttribute()
    {
        return $this->userlevel === 'admin';
    }

    


    public function getIsUserAttribute()
    {
        return $this->userlevel === 'user';
    }

   


    public function getTotalBookingsAttribute()
    {
        return $this->bookings()->count();
    }

   


    public function getPendingBookingsAttribute()
    {
        return $this->bookings()->pending()->count();
    }


    public function getCompletedBookingsAttribute()
    {
        return $this->bookings()->completed()->count();
    }
}