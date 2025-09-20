<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;

use  App\Model\Branch;

class BranchController extends Controller
{
    public function __construct(

        private Branch $branch
     ){}

     public function get_branches()

         {

           try{
            $details = $this->branch
                ->whereNotNull('email')
                ->whereNotNull('phone')
                ->whereNotNull('address')
                ->where('status', 1)
                ->get(['email', 'phone', 'address']);

             return response()->json($details);
           }
           catch (\Exception $e){

              return response()->json(['error','An error occur while submitting'],400);

           }

         }

 }
