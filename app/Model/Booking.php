<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = ['location', 'seats', 'branch_id', 'available' ,'booking_date', 'booking_time', 'special','name', 'email_or_phone', 'is_verified', 'otp', 'bookingId', 'status'];

    public function scopePendings($query){
        return $query->where('status','0');
    }
    public function scopeConfirmed($query){
        return $query->where('status','1');
    }
    public function scopeRejected($query){
        return $query->where('status','2');
    }
    public function scopecancelled($query){
        return $query->where('status','3');
    }
    public function scopeclosed($query){
        return $query->where('status','4');
    }
    public function scopeIncomplete($query){
        return $query->where('status','5');
    }
    public function scopeReschedule($query){
        return $query->where('status','6');
    }
}
