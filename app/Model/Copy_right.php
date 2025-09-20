<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Copy_right extends Model
{
    use HasFactory;

    protected $fillable = [
        'year',
        'company_name',
    ];
}
