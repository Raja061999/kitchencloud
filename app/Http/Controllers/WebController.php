<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\SocialMedia;
use App\Model\Feedback;
use DB;
use App\Model\Branch;
use App\Model\HomeFeedback;
use App\Model\gallery;

class WebController extends Controller
{
    public function home()
    {
        $socialdata = SocialMedia::where('status', 1)->get();
        $data=Feedback::all();
        $home_data=HomeFeedback::where('status', 1)->get();
         $branch = Branch::find(1);

        return view('web.home',compact('socialdata','home_data','data','branch'));
    }
    public function footer()
    {
        return view('layouts.includes.web_footer', compact('val'));
    }

    public function gallery()
    {
        $galleries = gallery::all();
        return view('web.gallery',compact('galleries'));
    }

    public function menu()
    {
        return view('web.menu');
    }

    public function contact()
    {
        $data = SocialMedia::where('status', 1)->get();
        $branchess=DB::table('branches')->get();

        return view('web.contact', compact('data', 'branchess'));
    }

    public function about()
    {
        return view('web.about');
    }

    public function promotion()
    {
        return view('web.promotion');
    }

    public function story()
    {
        return view('web.story');
    }

    public function galleryCategory(String $type = all) // ?name
    {
        return view('web.galleryCategory',compact('type'));
    }
    public function weberror()
    {
        return view('errors.web404');
    }
    public function privacyPolicy()
    {
        return view('web.privacy-policy');
    }
    public function termsAndConditions()
    {
        return view('web.terms-conditions');
    }

}
