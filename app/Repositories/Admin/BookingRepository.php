<?php
namespace App\Repositories\Admin;

use App\Model\Booking;
use App\Model\Branch;
use App\Model\TableInfo;
use Illuminate\Support\Facades\Mail;
use App\Mail\SeatsAllocated;
use App\Mail\SeatsRejected;
use App\Mail\SeatsCancelled;
use App\Mail\SeatsClosed;
use App\Interfaces\Admin\BookingInterface;
use Exception;
use Throwable;
use Carbon\Carbon;
use App\Http\Resources\Core;

class BookingRepository implements BookingInterface
{


    private $bookings;
    private $branch;
    private $tableInfo;
    private $core;
    private $columns;


    public function __construct(Booking $bookings, Branch $branch, TableInfo $tableInfo, Core $core)
    {
        $this->core = $core;
        $this->columns = ['location', 'seats', 'booking_date', 'booking_time', 'special', 'name', 'email_or_phone'];
        $this->tableInfo = $tableInfo;
        $this->branch = $branch;
        $this->bookings = $bookings;
    }
    public function index($request)
    {
        try {
            $search = $request['search'];
            $bookings = $this->core->search($request, $this->bookings->where('status', '!=', '5'), $this->columns);
            return view('admin-views.bookings.index', compact('bookings', 'search'));

        } catch (Exception $e) {
            return $this->core->message(false, $e->getMessage(),400);
        }
    }

    public function changeStatus($id, $status)
    {
        try {
            $total_seat = 0;
            $today = Carbon::today()->format('Y-m-d');
            $user_date = $this->bookings->where('id', $id)->pluck('booking_date')->first();
            if($user_date < $today){
                return $this->core->toastr($this->core->translate('Can_not_alter_previous_date_bookings'),'error');
            }
            $user = $this->bookings->where('id', $id)->pluck('email_or_phone')->first();
            $user_data = $this->bookings->where('id', $id)->select('booking_date', 'booking_time', 'branch_id')->first();
            $user_count = $this->bookings->where('booking_date', $user_data['booking_date'])->where('booking_time', $user_data['booking_time'])->where(['status' => '1'])->count();

            $tableinfo = $this->tableInfo->where('branch_id', $user_data['branch_id'])->pluck('table_info')->first();
            foreach (json_decode($tableinfo, true) as $table) {
                $total_seat = $total_seat + $table['seat_count'];
            }

            $booking = $this->bookings->findOrFail($id);

            if ($status == '1') { //confirm

                if ($user_count > 0) {
                    $booked_seats = 0;
                    $table_seats = $this->bookings->where('booking_date', $user_data['booking_date'])->where('booking_time', $user_data['booking_time'])->where(['status' => '1'])->get('seats');
                    foreach (json_decode($table_seats, true) as $table) {
                        $booked_seats = $booked_seats + $table['seats'];
                    }
                    $available_seats = $total_seat - $booked_seats;
                    $user_seats = $this->bookings->where('id', $id)->pluck('seats')->first();

                    if ($available_seats < $user_seats) {
                        return $this->core->toastr($user_seats . $this->core->translate(' Seats not Available'),'error');
                    }
                }

                $booking->status = '1';
                $booking->save();
                session()->flash('toastr', ['type' => 'success', 'message' => 'Booking Approved']);
                Mail::to($user)->send(new SeatsAllocated());
                return redirect()->route('admin.bookings.index');
            } elseif ($status == '3') { //cancel
                $booking->status = $status;
                $booking->save();
                session()->flash('toastr', ['type' => 'success', 'message' => 'Booking cancelled']);
                Mail::to($user)->send(new SeatsCancelled());
            } elseif ($status == '4') { //close
                $booking->status = $status;
                $booking->save();
                session()->flash('toastr', ['type' => 'success', 'message' => 'Booking Closed']);
                Mail::to($user)->send(new SeatsClosed());
            } else { //reject
                $booking->status = $status;
                $booking->save();
                session()->flash('toastr', ['type' => 'success', 'message' => 'Booking Rejected']);
                Mail::to($user)->send(new SeatsRejected());
            }


            // Redirect back to the booking list or perform any other action
            return redirect()->back()->with('success', 'Booking status changed successfully');
        } catch (Throwable $th) {
            return $this->core->message(false, $th->getMessage(),400);
        }
    }

    public function create()
    {
        try {
            $tableInfo = [];

            $branches = $this->branch->where(['status' => 1])->get();

            return view('admin-views.bookings.create', compact('branches'));

        } catch (Exception $e) {
            return $this->core->message(false, $e->getMessage(),400);
        }
    }

    public function fetchData($request, $id, $date, $time, $seats)
    {
        try {
            $startTime = Carbon::parse($time)->format('H:i');
            $endTime = Carbon::parse($time)->addMinutes(30 - (Carbon::parse($time)->minute % 30))->format('H:i');
            $date = Carbon::parse($date)->format('Y-m-d');
            $currentDate = Carbon::now()->format('Y-m-d');
            $currentTime = Carbon::now()->format('H:i');

            $validate_date = Carbon::parse($date);
            $dayOfWeek = $validate_date->format('l');
            $weekDay = $validate_date->isWeekday();
            $weekEnd = $validate_date->isWeekend();
            $isWeekend = $weekEnd ? '1' : '0';

            $time_validate = $this->bookings->where('branch_id', $id)
                ->where(['status' => '1'])
                ->where('booking_date', $date)
                ->whereTime('booking_time', $startTime . ':00')
                ->pluck('booking_time');


            if ($currentDate == $date) {
                if ($currentTime > $startTime) {
                    return response()->json(['data' => null]);
                }
            }

            $bookingStartTime = [];
            $bookingEndTime = [];

            if ($time_validate) {
                foreach ($time_validate as $times) {
                    $carbonStartTime = Carbon::createFromFormat('H:i:s', $times);
                    $carbonEndTime = $carbonStartTime->copy()->addHour();
                    $bookingStartTime[] = $carbonStartTime->format('H:i:s');
                    $bookingEndTime[] = $carbonEndTime->format('H:i:s');
                }
            }

            $totalSeats = 0;
            $booked_seats = 0;
            $branch = $this->tableInfo->where('branch_id', $id)->value('table_info');
            if ($branch) {
                foreach (json_decode($branch, true) as $key => $value) {
                    $totalSeats = $totalSeats + $value['seat_count'];
                }
            } else {
                return response()->json(['data' => null]);
            }

            if ($isWeekend == 1) {
                $time_validation = $this->branch->where(['status' => 1])
                    ->where('id', $id)
                    ->whereTime('Weekend_op_time', '<=', $startTime)
                    ->whereTime('Weekend_cl_time', '>', $startTime)
                    ->first();
            } else {
                $time_validation = $this->branch->where(['status' => 1])
                    ->where('id', $id)
                    ->whereTime('Weekday_op_time', '<=', $startTime)
                    ->whereTime('Weekday_cl_time', '>', $startTime)
                    ->first();
            }

            if (!$time_validation) {
                return response()->json(['data' => null]);
            }
            $booked_count = 0;
            $booked = $this->bookings->where('branch_id', $id)
                ->where(['status' => '1'])
                ->whereDate('booking_date', $date)
                ->whereTime('booking_time', '>=', $bookingStartTime)
                ->whereTime('booking_time', '<', $bookingEndTime)
                ->pluck('seats');

            if ($booked == []) {
                return response()->json(['data' => $totalSeats]);
            } else {
                foreach ($booked as $key => $value) {
                    $booked_count = $booked_count + $value;
                }
            }
            $booked_seats = $booked_count;
            $balanced_seats = $totalSeats - $booked_seats;
            $balanced_seats = ($balanced_seats < 0) ? 0 : $balanced_seats;

            return response()->json(['data' => $balanced_seats]);
        } catch (Throwable $th) {
            return $this->core->message(false, $th->getMessage(),400);
        }
    }

    public function store($request)
    {

        try {

            $total_seats = 0;
            $request->seat_time = Carbon::parse($request->seat_time)->format('H:i');
            $location = $this->branch->where('id', $request->location_id)->value('name');

            $startHour = Carbon::createFromFormat('H:i', $request->seat_time);
            $afterHour = $startHour->copy()->addHour();
            $beforeHour = $startHour->copy()->subHour();


            $seatCount = $this->tableInfo->where(['branch_id' => $request->location_id])->value('table_info');
            $seatCount = json_decode($seatCount, true);
            foreach ($seatCount as $key => $value) {
                $total_seats = $total_seats + $value['seat_count'];

            }

            if ($total_seats < $request->no_of_seat) {
                return $this->core->toastr($request->no_of_seat . $this->core->translate(' Seats not Available'),'error');
            }

            $location = $this->branch->where('id', $request->location_id)->value('name');

            $bookings = $this->bookings;
            $bookings->name = $request->name;
            $bookings->available = $total_seats;
            $bookings->location = $location;
            $bookings->branch_id = $request->location_id;
            $bookings->special = $request->customize;
            $bookings->email_or_phone = $request->email_or_mobile;
            $bookings->seats = $request->no_of_seat;
            $bookings->booking_date = $request->seat_date;
            $bookings->booking_time = $request->seat_time;
            $bookings->is_verified = 1;
            $bookings->created_by = '1';
            $bookingId = preg_replace('/[^0-9]/', '', Carbon::now()->format('Y-m-d H:i:s'));
            $bookings->bookingId = $bookingId;
            $bookings->save();

            return $this->core->toastr($this->core->translate(' Reserved successfully!'));

        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);

        }
    }

    public function edit($id)
    {
        try {
            $bookings = $this->bookings->where('id', $id)->first();

            return view('admin-views.bookings.edit', compact('bookings'));

        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);

        }
    }

    public function update($request, $id)
    {
        try {
            $total_seats = 0;

            $request->seat_time = Carbon::parse($request->seat_time)->format('H:i');
            if (!(filter_var($request->email_or_mobile, FILTER_VALIDATE_EMAIL)) && !(preg_match('/^\d{10,}$/', $request->email_or_mobile))) {
                return $this->core->toastr($request->email_or_mobile .$this->core->translate('not_valid'),'error');
            }
            $seatCount = $this->tableInfo->where(['branch_id' => $request->location_id])->value('table_info');
            $seatCount = json_decode($seatCount, true);
            foreach ($seatCount as $key => $value) {
                $total_seats = $total_seats + $value['seat_count'];

            }

            if ($total_seats < $request->no_of_seat) {
                return $this->core->toastr($request->no_of_seat .$this->core->translate(' Seats not Available'),'error');
            }

            $location = $this->branch->where('id', $request->location_id)->value('name');

            $bookings = $this->bookings->find($id);
            $bookings->name = $request->name;
            $bookings->location = $location;
            $bookings->available = $total_seats;
            $bookings->branch_id = $request->location_id;
            $bookings->special = $request->customize;
            $bookings->email_or_phone = $request->email_or_mobile;
            $bookings->seats = $request->no_of_seat;
            $bookings->booking_date = $request->seat_date;
            $bookings->booking_time = $request->seat_time;
            $bookings->is_verified = 1;
            $bookings->save();

            return $this->core->toastr($this->core->translate('Reservation Updated successfully!'));
        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);
        }
    }

    public function destroy($id)
    {
        try {
            $bookings = $this->bookings->find($id);
            $bookings->delete();
            return $this->core->toastr($this->core->translate('Booking removed!'));
        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);

        }
    }

    public function incomplete($request)
    {
        try {
            $search = $request['search'];
            $query = $this->bookings::incomplete();
            $bookings = $this->core->search($request, $query, $this->columns);
            return view('admin-views.bookings.incomplete', compact('bookings', 'search'));

        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);
        }
    }

    public function pending($request)
    {
        try {
            $search = $request['search'];
            $query = $this->bookings::pendings();
            $bookings = $this->core->search($request, $query, $this->columns);
            return view('admin-views.bookings.pendings', compact('bookings', 'search'));

        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);
        }
    }

    public function confirmed($request)
    {
        try {
            $search = $request['search'];
            $query = $this->bookings::confirmed();

            $bookings = $this->core->search($request, $query, $this->columns);
            return view('admin-views.bookings.confirmed', compact('bookings', 'search'));
        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);
        }
    }

    public function reschedule($request)
    {
        try {
            $search = $request['search'];
            $query = $this->bookings::reschedule();
            $bookings = $this->core->search($request, $query, $this->columns);
            return view('admin-views.bookings.reschedule', compact('bookings', 'search'));

        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);
        }
    }
    
    public function closed($request)
    {
        try {
            $search = $request['search'];
            $query = $this->bookings::closed();

            $bookings = $this->core->search($request, $query, $this->columns);

            return view('admin-views.bookings.closed', compact('bookings', 'search'));
        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);
        }
    }

    public function rejected($request)
    {
        try {
            $search = $request['search'];
            $query = $this->bookings::rejected();
            $bookings = $this->core->search($request, $query, $this->columns);
            return view('admin-views.bookings.rejected', compact('bookings', 'search'));

        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);

        }
    }

    public function cancelled($request)
    {
        try {
            $search = $request['search'];
            $query = $this->bookings::cancelled();

            $bookings = $this->core->search($request, $query, $this->columns);

            return view('admin-views.bookings.cancelled', compact('bookings', 'search'));

        } catch (Throwable $th) {
            return $this->core->message(false,$th->getMessage(),400);

        }
    }


}
