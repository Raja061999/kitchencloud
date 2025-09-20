<?php

namespace App\Model;
use App\Model\gallery;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class gallery_category extends Model
{
    use HasFactory,SoftDeletes;
    
    public function translations(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany('App\Model\Translation', 'translationable');
    }

    function gallery(){
        return $this->belongsTo(gallery::class,'category_id');
    }
}
