<?php

namespace App\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use App\Model\TableInfo;
use App\Model\Rating;

class Branch extends Authenticatable
{
    use Notifiable,SoftDeletes;

    protected $casts = [
        'coverage' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    public function tableinfo()
    {
        return $this->belongsToMany(TableInfo::class, 'table_infos', 'branch_id', 'table_info');
    }
    public function ratings(){
        return $this->morphMmany(Rating::class,'rateable');
    }
}
