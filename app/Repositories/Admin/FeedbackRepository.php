<?php

namespace App\Repositories\Admin;


use App\Interfaces\Admin\FeedbackInterface;
use App\Model\Feedback;
use App\Mail\FeedbackAcknowledgmentEmail;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\Core;
use Mail;




class FeedbackRepository implements FeedbackInterface{

    protected $feedback;
    public $core;

    public function __construct(Feedback $feedback,Core $core)
    {
        $this->core=$core;
        $this->feedback = $feedback;
        $this->columns=['name','email','message','type'];
        $this->core = $core;

    }
    public function index($request)
    {
        $search = $request['search'];
        $query = $this->feedback;
        $feedback=$this->core->search($request,$query,$this->columns);
        return view('admin-views.feedback.index', compact('feedback', 'search'));
    }

    public function edit($request, $id)
    {
        try {
            $feedback =  $this->feedback::findOrFail($id);
            return view('admin-views.feedback.edit',compact('feedback'));
        } catch (\Exception $th) {
            return response()->json(['message'=>$th->getMessage()]);
        }
    }
    public function update($request, $id)
    {
        $request->validate(
            [
                'name' => 'required',
                'email' => 'required|email|regex: /^(.+)@(.+)\.(.+)$/',
                'message' => 'required',
            ]
        );
        try {
            $feedback =  $this->feedback::findOrFail($id);
            $feedback->update($request->all());
           return $this->core->toastr('Contact Feedback Updated','success','admin.feedback.index');
        } catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()]);
        }
    }
    public function destroy($id)
    {
         try {
            $this->feedback::find($id)->delete();
            return $this->core->toastr('Contact Feedback Deleted','success','admin.feedback.index');

        } catch (\Exception $th) {
            return response()->json(['message'=>$th->getMessage()]);
        }
    }
    public function feedback($request){
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email'=>'required|email|regex:/^(?!.*[$%#$%$#])[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|not_regex:/^[0-9]*$/',
                'comment'=>'required|min:5',
                'type' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()], 400);
            }

                $feedback= new Feedback;
                $feedback->name = $request->input('name');
                $feedback->email =  $request->input('email');
                $feedback->message = $request->input('comment');
                $feedback->type = $request->input('type');
                $feedback->save();

                if($feedback){
                    Mail::to($request['email'])->send(new FeedbackAcknowledgmentEmail());
                    redirect()->back()->with('success','Feedback Submitted Successfully');
                    }

                if($feedback){
                    return response()->json(['status'=>true,'message'=>'feedback created'],200);
                }
              //send acknowledgement mail

        } catch (\Throwable $th) {
            return response()->json(['message'=>$th->getMessage()]);
        }
    }
    public function store($request){

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|regex:/^(?!.*[$%#$%$#])[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|not_regex:/^[0-9]*$/',
            'comment' => 'required|min:5',
        ]);
        if($validator->fails()){
            $this->core->toastr($validator->errors()->first(), 'error');
            return back()->withInput();
        }
        try {
                $feedback = new Feedback;
                $feedback->name = $request->input('name');
                $feedback->email =  $request->input('email');
                $feedback->message = $request->input('comment');
                $feedback->type = "contact";
                $feedback->save();
            return $this->core->toastr('Contact Feedback Created', 'success', 'admin.feedback.index');

        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()]);
        }
    }
}
