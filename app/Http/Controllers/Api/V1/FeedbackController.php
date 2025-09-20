<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FeedbackController extends Controller 
{

    public function feedback(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|regex:/^(?!.*[$%#$%$#])[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|not_regex:/^[0-9]*$/',
            'comment'=>'required|min:5',
            'type'=>'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 400);
        }

        try{

            $feedback= new Feedback;
            $feedback->name = $request->input('name');
            $feedback->email =  $request->input('email');
            $feedback->message = $request->input('comment');
            $feedback->type = $request->input('type');
            $feedback->save();
            if($feedback){
                return response()->json(['status'=>true,'msg'=>'feedback created'],200);
            }
            else{
                return response()->json(['status'=>true,'msg'=>'feedback updation issue'],400);
                
            }
        }//end try
        catch(Exception $e)
        {
            return redirect()->back()->with('error','An error occur while submitting feedback');
        }
    }
    

}
