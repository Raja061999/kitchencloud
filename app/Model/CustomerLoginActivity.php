<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Model\Customer;
class CustomerLoginActivity extends Model
{
    use HasFactory;
    protected $fillable = ['logout_time'];
    public function user(){
        return $this->belongsTo(Customer::class,'customer_id');
    }
}
