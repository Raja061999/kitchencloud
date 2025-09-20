<?php

namespace App\Repositories\Admin;

use App\Model\HomeFeedback;
use Illuminate\Support\Facades\Mail;
use App\Mail\HomeFeedbackAcknow;
use App\Interfaces\Admin\HomeFeedbackInterface;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\Core;

class HomeFeedbackRespository implements HomeFeedbackInterface
{

    public $feedback;
    public $core;
    public function __construct(HomeFeedback $feedback, Core $core)
    {
        $this->feedback = $feedback;
        $this->core=$core;
    }

    public function index($request)
    {    $query_param = [];
        $search = $request['search'];
        $columns=['email','text'];
        $feedback=$this->core->search($request,$this->feedback,$columns);
        return view('admin-views.feedback.sub-index', compact('feedback','search'));
    }

    public function homefeedback($request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|regex:/^(?!.*[$%#$%$#])[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|not_regex:/^[0-9]*$/',
            'comment' => 'required|min:5',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 400);
        }

        try {
            $homefeedback = new HomeFeedback;

            $homefeedback->name = $request->input('name');
            $homefeedback->email = $request->input('email');
            $homefeedback->text = $request->input('comment');
            $homefeedback->save();

            if ($homefeedback) {
                Mail::to($request['email'])->send(new HomeFeedbackAcknow());
                redirect()->back()->with('success', ' Feedback Submitted Successfully');
            }

            //send acknow mail
            if ($homefeedback) {
                return response()->json(['status' => true, 'msg' => ' Home feedback created'], 200);
            }

        } catch (\Throwable $th) {
            return response()->json(['msg' => $th->getMessage()]);
        }
    }

    public function status($request)
    {
        $feedback = $this->feedback->find($request->id);
        $feedback->status = $request->status;
        $feedback->save();

        return $this->core->toastr("Feedback status updated!");

    }

    public function store($request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|regex:/^(?!.*[$%#$%$#])[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|not_regex:/^[0-9]*$/',
            'comment' => 'required|min:5',
        ]);
        if ($validator->fails()) {
            $this->core->toastr($validator->errors()->first(), 'error');
            return back()->withInput();
        }
        try {
            $feedback = new HomeFeedback;
            $feedback->name = $request->input('name');
            $feedback->email =  $request->input('email');
            $feedback->text = $request->input('comment');
            $feedback->status = 1;
            $feedback->save();
            // return redirect()->route('admin.feedback.sub-index');
            return $this->core->toastr('Customer Feedback Created', 'success', 'admin.feedback.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()]);
        }
    }
}
