<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Model\Customer;
use App\Model\Product;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'product_id', 'rating'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
