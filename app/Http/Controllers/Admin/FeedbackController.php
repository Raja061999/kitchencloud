<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Admin\FeedbackInterface;
use Gate;
use Symfony\Component\HttpFoundation\Response;


class FeedbackController extends Controller
{

    protected $feedback;

    public function __construct(FeedbackInterface $feedback){
        $this->feedback = $feedback;
    }

    public function index(Request $request)
    {
        abort_if(Gate::denies('contact_feedback_list_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $response=$this->feedback->index($request);
        return $response;
    }

    public function edit(Request $request,$id){
        $response=$this->feedback->edit($request,$id);
        return $response;
    }

    public function update(Request $request,$id){
        $response=$this->feedback->update($request,$id);
        return $response;
    }


    public function feedback(Request $request)
    {
        $response=$this->feedback->feedback($request);
        return $response;
    }


    public function destroy($id){
        $response=$this->feedback->destroy($id);
        return $response;

    }

    public function create()
    {
        return view('admin-views.feedback.create');
    }

    public function store(Request $request){
        $response = $this->feedback->store($request);
        return $response;

    }
}
