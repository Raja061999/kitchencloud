<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Admin\BranchInterface;
use App\Interfaces\Web\BranchInterface as webBranchInterface;

class BranchController extends Controller
{
    private BranchInterface $branchInterface;
    private webBranchInterface $webBranchInterface;
    public function __construct(BranchInterface $branchInterface, webBranchInterface $webBranchInterface)
    {
        $this->branchInterface = $branchInterface;
        $this->webBranchInterface = $webBranchInterface;
    }
    /**
     * @OA\Get(
     * path="/api/mobile/branch/branchDetails",
     * summary="Branch list with details",
     * operationId="list",
     * tags={"Branch Details"},
     * security={{"bearerAuth":{}}},
     *  @OA\Response(
     *         response=200,
     *         description="Branch list with details"
     *     ),
     *   )
     */
    public function list(Request $request)
    {
        $response = $this->branchInterface->list($request);
        return response()->json(['status' => true, 'data' => $response, 'message' => 'Branch List'], 200);
    }

    /**
     * @OA\Get(
     * path="/api/mobile/branch/list",
     * summary="Branch List",
     * description="Get all the branch List",
     * operationId="branch_Details",
     * tags={"Reservation"},
     * security={{"bearerAuth":{}}},
     *  @OA\Response(
     *         response=200,
     *         description="Branch List"
     *     ),
     *   )
     */
    public function branch_Details(Request $request)
    {
        $response = $this->webBranchInterface->branch_Details($request);
        return $response;
    }

    /**
     * @OA\Post(
     *     path="/api/mobile/branch/seatShow",
     *     operationId="branch_seat_show",
     *     tags={"Reservation"},
     *     summary="Get Seat Information for given date and time",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="branch id and booking details",
     *         @OA\JsonContent(
     *             @OA\Property(property="branch_id", type="integer"),
     *             @OA\Property(property="location", type="string"),
     *             @OA\Property(property="booking_date", type="string"),
     *             @OA\Property(property="booking_time", type="string"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Seat Information"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Authorization Failed"
     *     )
     * )
     */
    public function branch_seat_show(request $request)
    {
        $response = $this->webBranchInterface->branch_seat_show($request);
        return $response;
    }

}
