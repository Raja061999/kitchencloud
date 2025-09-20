<?php

namespace App\Model;


use App\Model\Branch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TableInfo extends Model
{
    use HasFactory;

    protected $fillable=['branch_id','table_info'];

    public function branch()
    {
        return $this->belongsToMany(Branch::class, 'branch_id');
    }
}
