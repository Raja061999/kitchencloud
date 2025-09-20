<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeFeedback extends Model
{

    use HasFactory;
    public $table = "home_feedbacks";
    protected $fillable =['email','text'];
    

}
