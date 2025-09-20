<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface BranchInterface{

    public function branch_Details();
    public function branch_seat_show(Request $request);
}
