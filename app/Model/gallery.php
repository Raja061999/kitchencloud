<?php

namespace App\Model;

use App\Model\gallery_category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class gallery extends Model
{
    use HasFactory,SoftDeletes;
    
    public function translations(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany('App\Model\Translation', 'translationable');
    }
    public function gallery_category(){
        return $this->hasMany(gallery_category::class,'category_id');
    }
}
