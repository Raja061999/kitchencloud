<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Admin\HomeFeedbackInterface;
use App\Http\Resources\Core;

class HomeFeedbackController extends Controller
{

    protected $feedback;
    private $core;
    public function __construct(HomeFeedbackInterface $feedback, Core $core){
        $this->feedback = $feedback;
        $this->core=$core;
    }

    public function index(Request $request){
        $this->core->global_gate('customer_feedback_list_access');
        $response=$this->feedback->index($request);
        return $response;
    }

    public function homefeedback(Request $request)  {
        $response=$this->feedback->homefeedback($request);
        return $response;
    }

    public function status(Request $request)
    {
        $response=$this->feedback->status($request);
        return $response;
    }

    public function create()
    {
        return view('admin-views.feedback.sub-create');
    }

    public function store(Request $request)
    {
        $response = $this->feedback->store($request);
        return $response;
    }


}
