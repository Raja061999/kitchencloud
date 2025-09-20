<?php

namespace App\Repositories\Web;

use Illuminate\Support\Facades\Validator;
use App\Interfaces\Web\BranchInterface;
use App\CentralLogics\Helpers;
use Illuminate\Http\Request;
use App\Model\Banner;
use App\Model\Branch;
use App\Model\Order;
use Carbon\Carbon;
use DB;

class BranchRepository implements BranchInterface{

    public function __construct(
        private Banner $banner,
        private Branch $branch,
    ){}

    private function parseWorkingTime($time, $format)
    {
        return Carbon::parse($time)->format($format);
    }

    public function branch_Details()
    {
        try {
            $branches = DB::table('branches')->select('id','name')->get();
            return response()->json(['status' => true, 'data' => $branches, 'message' => 'Branch List'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }
    public function branch_seat_show(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location' => 'required',
            'booking_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 403);
        }

        try {

            $branch_id=$request->branch_id;
            $location=$request->location;
            $date=$request->booking_date;
            $time =$request->booking_time?$this->parseWorkingTime($request->booking_time, 'H:i'):'';
            $time_difference = 30;

            $parts = explode('-', $date);
            if (count($parts) === 3) {
                $newDate = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            }

            //check weekend or not

            $validate_date = Carbon::parse($date);
            $weekDay = $validate_date->isWeekday();
            $weekEnd = $validate_date->isWeekend();
            $isWeekend = $weekEnd ? '1' : '0';

            $pastTimeSlots = [];
            $breakfastTimeSlots = [];
            $lunchTimeSlots = [];
            $dinnerTimeSlots = [];

            $current_date=Carbon::now()->format('d-m-Y');

            if(empty($time)){
                if($isWeekend == 1){
                    $working_time = $this->branch->where(['status' => 1])
                        ->where('id', $branch_id)
                        ->select('Weekend_op_time','Weekend_cl_time')
                        ->first();

                    $activeTime = $working_time['Weekend_op_time'];
                    if($date == $current_date){
                        $activeTime =  Carbon::now()->addMinutes(30 - (Carbon::now()->minute % 30))->format('H:i');
                    }
                    $currentTime = $this->parseWorkingTime($working_time['Weekend_op_time'], 'H:i');
                    while ($currentTime < $this->parseWorkingTime($working_time['Weekend_cl_time'], 'H:i')) {

                        if($activeTime > $currentTime){
                            $pastTimeSlots[] = $this->parseWorkingTime($currentTime, 'h:i A');
                        }
                        if($currentTime <= '11:30'){
                            $breakfastTimeSlots[] = $this->parseWorkingTime($currentTime, 'h:i A');
                        }else if($currentTime > '11:30' && $currentTime < '16:00'){
                            $lunchTimeSlots[] = $this->parseWorkingTime($currentTime, 'h:i A');
                        }else{
                            $dinnerTimeSlots[] = $this->parseWorkingTime($currentTime, 'h:i A');
                        }
                        // Add 30 minutes to the current time
                        $currentTime = Carbon::parse($currentTime)->addMinutes($time_difference)->format('H:i');
                    }
                }else{
                    $working_time = $this->branch->where(['status' => 1])
                        ->where('id', $branch_id)
                        ->select('Weekday_op_time','Weekday_cl_time')
                        ->first();

                    $activeTime = $working_time['Weekday_op_time'];
                    if($date == $current_date){
                        $activeTime =  Carbon::now()->addMinutes(30 - (Carbon::now()->minute % 30))->format('H:i');
                    }
                    $currentTime = $this->parseWorkingTime($working_time['Weekday_op_time'], 'H:i');
                    while ($currentTime < $this->parseWorkingTime($working_time['Weekday_cl_time'], 'H:i')) {

                        if($activeTime > $currentTime){
                            $pastTimeSlots[] = $this->parseWorkingTime($currentTime, 'h:i A');
                        }
                        if($currentTime <= '11:30'){
                            $breakfastTimeSlots[] = $this->parseWorkingTime($currentTime, 'h:i A');
                        }else if($currentTime > '11:30' && $currentTime < '16:00'){
                            $lunchTimeSlots[] = $this->parseWorkingTime($currentTime, 'h:i A');
                        }else{
                            $dinnerTimeSlots[] = $this->parseWorkingTime($currentTime, 'h:i A');
                        }
                        // Add 30 minutes to the current time
                        $currentTime = Carbon::parse($currentTime)->addMinutes($time_difference)->format('H:i');

                    }
                }

                $booked_time = DB::table('bookings')
                                    ->where('status','1')
                                    ->where('location', $location)
                                    ->whereDate('booking_date',$newDate)
                                    ->select('booking_time','seats')->get();

                $timeSlotList = [];
                $uniqueTimes = [];
                $seat_time = [];
                if ($booked_time) {

                    $seatings = 0;
                    $table_infos = DB::table('table_infos')->where('branch_id', $branch_id)->first();
                    $jsonData = $table_infos->table_info;
                    $data = json_decode($jsonData, true);
                    $validateSeats = 0;
                    foreach ($data as $item) {
                        if (isset($item['seat_count'])) {
                            $seatCount = intval($item['seat_count']);
                            $validateSeats += $seatCount;
                        }
                    }

                    foreach($booked_time as $seats){
                        if (!in_array($seats->booking_time, $uniqueTimes)) {
                            $uniqueTimes[] = $seats->booking_time;
                        }
                    }
                    $booked = [];
                    foreach($uniqueTimes as $valid_time){
                        $booked[] = DB::table('bookings')
                                    ->where('status','1')
                                    ->where('location', $location)
                                    ->whereDate('booking_date',$newDate)
                                    ->whereTime('booking_time',$valid_time)
                                    ->select('booking_time','seats')->get();
                    }

                    foreach($booked as $key){
                        foreach($key as $value){
                            if(in_array($value->booking_time, $seat_time)){
                                $seat_time[] = $value->booking_time;
                                $seatings += $value->seats;
                            }else{
                                $seat_time[] = $value->booking_time;
                                $seatings = $value->seats;
                            }
                        }
                    }

                    if($seatings == $validateSeats){
                        foreach($booked_time as $times){
                            $timeSlotList[] = Carbon::parse($times->booking_time)->format('h:i A');
                        }
                    }else{
                        $timeSlotList = [];
                    }
                } else {
                    $timeSlotList = [];
                }
                $filledSlots = array_merge($pastTimeSlots, $timeSlotList);
                $data = [
                    'breakfastTimeSlots' => $breakfastTimeSlots,
                    'lunchTimeSlots' => $lunchTimeSlots,
                    'dinnerTimeSlots' => $dinnerTimeSlots,
                    'disabledSlots' => $filledSlots,
                    'pastTimeSlots' => $pastTimeSlots,
                    'bookedtimeSlotList' => $timeSlotList,
                ];

                return response()->json(['status' => true, 'data' => $data, 'message' => 'Time Information'], 200);
            }

            if($isWeekend == 1){
                $time_validation = $this->branch->where(['status' => 1])
                                        ->where('id', $branch_id)
                                        ->whereTime('Weekend_op_time','<=',$time)
                                        ->whereTime('Weekend_cl_time','>',$time)
                                        ->first();
            }else{
                $time_validation = $this->branch->where(['status' => 1])
                                        ->where('id', $branch_id)
                                        ->whereTime('Weekday_op_time','<=',$time)
                                        ->whereTime('Weekday_cl_time','>',$time)
                                        ->first();
            }

            if(!$time_validation){
                $data = 'Seat Count Empty';
                return response()->json(['status' => true, 'data' => $data, 'message' => 'Seat Information'], 200);
            }

            // Parse the time value into a Carbon instance
            $bookingStartTime = Carbon::createFromFormat('H:i', $time);

            $booking = DB::table('bookings')
                ->where('branch_id', $branch_id)
                ->where('status','1')
                ->where('location', $location)
                ->whereDate('booking_date',$newDate)
                ->whereTime('booking_time',$time.':00')
                ->select('seats', 'booking_date','booking_time')
                ->get();

            $table_infos = DB::table('table_infos')->where('branch_id', $branch_id)->first();
            $jsonData = $table_infos->table_info;
            $data = json_decode($jsonData, true);
            $totalSeatCount = 0;
            foreach ($data as $item) {
                if (isset($item['seat_count'])) {
                    $seatCount = intval($item['seat_count']);
                    $totalSeatCount += $seatCount;
                }
            }

                $sum=0;
                $booking = $booking == [] ? 0 : $booking;
                foreach($booking as $vsal){
                    $sum +=$vsal->seats;
                }
                if(empty($sum)){
                    $val=$totalSeatCount;
                }else{
                    $val= $totalSeatCount-$sum;
                    if($val <= 0){
                        $data = 'Seat Count Empty';
                        return response()->json(['status' => true, 'data' => $data, 'message' => 'Seat Information'], 200);
                    }
                }

            $data = [
                'totalSeatCount' => $totalSeatCount,
                'balance_seat' => $val,
            ];
            return response()->json(['status' => true, 'data' => $data, 'message' => 'Seat Information'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }

}
