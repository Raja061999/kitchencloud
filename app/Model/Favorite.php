<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Model\Customer;

class Favorite extends Model
{
    use HasFactory;

    public function customers(){
        return $this->belongsToMany(Customer::class,'product_id','customer_id');
    }
}
