<?php

namespace App\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Model\Rating;

class Product extends Model
{
    use SoftDeletes;

    protected $casts = [
        'tax' => 'float',
        'price' => 'float',
        'status' => 'integer',
        'discount' => 'float',
        'set_menu' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'wishlist_count' => 'integer',
        'total_stock' => 'integer',
        'special_menu' => 'integer',
        'is_veg' => 'integer',
        'full_description' => 'string',
    ];

    protected $appends = ['ratings','bestSeller','currency'];


    public function getCustomAttribute()
    {
        return "I am custom";
    }

    public function translations(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany('App\Model\Translation', 'translationable');
    }

    public function scopeActive($query)
    {
        return $query->where('status', '=', 1);
    }

    public function reviews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class)->latest();
    }

    public function rating()
    {
        return $this->hasMany(Review::class)
            ->select(DB::raw('avg(rating) average, product_id'))
            ->groupBy('product_id');
    }

    protected static function booted()
    {
        static::addGlobalScope('translate', function (Builder $builder) {
            $builder->with(['translations' => function($query){
                return $query->where('locale', app()->getLocale());
            }]);
        });
    }

    public function favoritedCustomer()
    {
        return $this->belongsToMany(Customer::class, 'favorites', 'product_id', 'customer_id');
    }

    public function ratings(){
        return $this->hasMany(Rating::class);
    }

    public function getRatingsAttribute(){
        if(self::ratings()->avg('rating') != null){
            return number_format(self::ratings()->avg('rating'), 1);
        }
    }

    public function getBestsellerAttribute()
    {
        $result = DB::table('order_details')
            ->join('products', 'products.id', '=', 'order_details.product_id')
            ->select('products.id as product_id', DB::raw('COUNT(order_details.product_id) as product_id_count'))
            ->groupBy('products.id')
            ->orderByDesc('product_id_count')
            ->limit(10)
            ->get();

        $resultArray = $result->pluck('product_id')->toArray();
        return in_array($this->id, $resultArray);
    }

    public function getCurrencyAttribute(){
        $symbol = DB::table('business_settings')
            ->join('currencies', 'business_settings.value', '=', 'currencies.currency_code')
            ->where('business_settings.key', 'currency')
            ->pluck('currencies.currency_symbol')
            ->first();

        return $symbol;
    }

}
