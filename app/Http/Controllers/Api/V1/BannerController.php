<?php
namespace App\Http\Controllers\Api\V1;

use App\Interfaces\Web\BranchInterface as webBranchInterface;
use Illuminate\Support\Facades\Validator;
use App\Interfaces\Web\BranchInterface;
use App\Http\Controllers\Controller;
use App\CentralLogics\Helpers;
use Illuminate\Http\Request;
use App\Model\Booking;
use App\Model\Banner;
use App\Model\Branch;
use Carbon\Carbon;
use DB;


class BannerController extends Controller
{
    private webBranchInterface $webBranchInterface;
    public function __construct(
        private Banner $banner,
        private Branch $branch,
        webBranchInterface $webBranchInterface
    ){
        $this->webBranchInterface = $webBranchInterface;
    }
    public function get_banners(){
        try {
            return response()->json($this->banner->active()->get(), 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }
    public function branch_Details(Request $request)
    {
        $response = $this->webBranchInterface->branch_Details($request);
        return $response;
    }
    public function branch_seat_show(request $request)
    {
        $response = $this->webBranchInterface->branch_seat_show($request);
        return $response;
    }
}
