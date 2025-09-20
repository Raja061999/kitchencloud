@extends('layouts.admin.app')
@section('title', translate('bookings List'))
@push('css_or_js')
<link rel="stylesheet" href="{{asset('assets/admin')}}/css/datetimepicker.min.css">
<style>
        .spinner_button.loading {
            background-color: #ccc;
            padding-right: 40px;
        }
        .spinner_button.loading:after {
            content: "";
            position: absolute;
            border-radius: 100%;
            right: 6px;
            top: 50%;
            width: 0px;
            height: 0px;
            margin-top: -2px;
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-left-color: #fff;
            border-top-color: #fff;
            animation: spin 0.6s infinite linear, grow 0.3s forwards ease-out;
        }
        @keyframes spin {
            to {
                transform: rotate(359deg);
            }
        }
        @keyframes grow {
            to {
                width: 14px;
                height: 14px;
                margin-top: -8px;
                right: 13px;
            }
        }
        .required-field::after {
        content: "*";
        color: red;
        margin-right: 10px;
        margin-left: 5px;
    }
    </style>
@endpush
@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/banner.png')}}" alt="">
                {{\App\CentralLogics\translate('edit_booking')}}
            </h2>
            <div class="col-lg-12 col-sm-4 col-md-6 d-flex justify-content-sm-end">
                <a href="{{route('admin.bookings.pending')}}" class="btn btn-primary">
                    <i class="tio-back-ui"></i>
                    {{\App\CentralLogics\translate('Back')}}
                </a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="{{route('admin.bookings.update',[$bookings['id']])}}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-5">
                                <label class="input-label required">{{\App\CentralLogics\translate('name')}}</label>
                                <input type="text" name="name" class="form-control name_field" maxlength="21" oninput="this.value=this.value.replace(/[^A-Za-z\s]+/, '').replace(/\s+/g, ' ');" placeholder="{{ translate('name') }}" value="{{$bookings['name']}}" {{ ($bookings['created_by'] == 0) ? 'readonly' : '' }}>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-5">
                                <label class="input-label required">{{\App\CentralLogics\translate('Email or Mobile Number')}}</label>
                                <input type="text" name="email_or_mobile" class="form-control" maxlength="50" placeholder="{{ translate('Email or Mobile Number') }}" value="{{$bookings['email_or_phone']}}" oninput="this.value=this.value.replace(/[^A-Za-z0-9\s@._-]+/, '');" {{ ($bookings['created_by'] == 0) ? 'readonly' : '' }}>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-5" id="type-location required">
                                <label class="input-label required">
                                    {{\App\CentralLogics\translate('location')}}
                                </label>
                                <select name="location_id" id="location_changes" class="form-control js-select2-custom" {{ ($bookings['created_by'] == 0) ? 'disabled' : '' }}>
                                    <option value="" data-id="">{{\App\CentralLogics\translate('Select Location')}}</option>
                                    @foreach(\App\Model\Branch::where(['status'=>1])->get() as $branch)
                                        <option value="{{$branch['id']}}" data-id="{{$branch['id']}}" {{ $branch['id'] == $bookings['branch_id'] ? 'selected' : ''}}>{{$branch['name']}}</option>
                                    @endforeach
                                </select>
                                <div class="text-danger" id="location_alert"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-5">
                                <div class="row">
                                    <div class="col">
                                        <label class="input-label required" for="datetime">{{\App\CentralLogics\translate('Date')}}</label>
                                        <div>
                                            <input type="date" id="seat_validate" name="seat_date" class="form-control" value="{{ date('Y-m-d', strtotime($bookings['booking_date'])) }}" {{ ($bookings['created_by'] == 0) ? 'readonly' : '' }}>
                                        </div>
                                        <div class="text-danger" id="seat_date_alert" value=""></div>
                                    </div>
                                    <div class="col">
                                        <label class="input-label required-field" for="datetime">{{\App\CentralLogics\translate('Time')}}</label>
                                        <div>
                                        <input type="text" id="seat_time" name="seat_time" value="{{$branch['seat_time']}}" class="form-control timePicker" {{ ($bookings['created_by'] == 0) ? 'readonly' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-5">
                                <label class="input-label">{{\App\CentralLogics\translate('Like to Customize Anything?')}}</label>
                                <input type="text" name="customize" class="form-control" value="{{$bookings['special']}}" placeholder="{{\App\CentralLogics\translate('Eg: Provide free Wi-Fi,...')}}" oninput="this.value=this.value.replace(/[^A-Za-z0-9\s]+/, '');" {{ ($bookings['created_by'] == 0) ? 'readonly' : '' }}>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-5">
                                <label class="input-label required">{{\App\CentralLogics\translate('Seats')}}</label>
                                <input type="text" name="no_of_seat" id="no_of_seat" class="form-control" placeholder="{{ translate('Enter Seats') }}" value="{{$bookings['seats']}}"  maxlength="2" oninput="this.value=this.value.replace(/[^\d]/g, '');" {{ ($bookings['created_by'] == 0) ? 'readonly' : '' }}>
                                <div class="text-success" id="totalSeats" value=""></div>
                                <div class="text-danger" id="no_seats" style="display:none"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row w-100">
                        <div class="col-sm-6 px-5">
                            @if ($bookings->status == '0')
                                <div class="d-flex flex-row">
                                    <a  href="{{ route('admin.changeBookingStatus', ['id' => $bookings->id, 'status' => '1']) }}"
                                        class="btn btn-outline-success  spinner_button" onclick="setLoader(this,true)"
                                        id="confirmBtn"
                                        data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('confirm_booking')}}"
                                        >
                                        <i class="tio tio-checkmark-circle action-icon"></i>{{\App\CentralLogics\translate('confirm')}}
                                    </a>
                                    <a  href="{{ route('admin.changeBookingStatus', ['id' => $bookings->id, 'status' => '2']) }}"
                                        class="btn btn-outline-danger  spinner_button" onclick="setLoader(this,true)"
                                        data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('reject_booking')}}"
                                        id="rejectBtn"
                                        >
                                        <i class="tio tio-checkmark-circle-outlined action-icon"></i>{{\App\CentralLogics\translate('reject')}}
                                    </a>
                                </div>
                            @elseif ($bookings->status == '1')
                                <div class="d-flex flex-row ">
                                    <span class="btn btn-outline-success spinner_button"
                                        disabled
                                        data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('booking_confirmed')}}"
                                        >
                                        {{\App\CentralLogics\translate('confirmed')}}
                                    </span>

                                </div>
                            @else
                                <div class="d-flex flex-row ">

                                    <span class="btn btn-outline-danger spinner_button" disabled
                                        data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('booking_rejected')}}"
                                    >
                                        {{\App\CentralLogics\translate('rejected')}}
                                    </span>
                                </div>
                            @endif
                        </div>
                        @if($bookings['created_by'] == 1)
                        <div class="col-sm-6 ">
                            <div class="d-flex justify-content-end gap-3">
                                <button type="submit" id="booking-submit"
                                    class="btn btn-primary" disabled>{{ \App\CentralLogics\translate('update') }}</button>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
@endsection
@push('script_2')
<script src="{{asset('assets/admin')}}/js/datetimepicker.min.js"></script>
<script>
    const selectElement = document.getElementById('seat_time');

const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.text = 'Select a time';
    defaultOption.selected = true; // Set it as the default option
    selectElement.appendChild(defaultOption);

    for(let times = 1; times <3; times++) {
        for (let hours = 1; hours <= 12; hours++) {
            for (let minutes = 0; minutes < 60; minutes += 30) {
                let ampm = 'AM';
                if(hours > 11 && times == 1){
                    ampm = 'PM';
                }else if(hours > 11 && times == 2){
                    ampm = 'AM';
                }else if(times == 2){
                    ampm = 'PM';
                }

                const displayHours = hours === 0 ? 12 : hours;
                const startTime = `${String(displayHours).padStart(2, '0')}:${String(minutes).padStart(2, '0')} ${ampm}`;

                const option = document.createElement('option');
                option.value = startTime;
                option.text = startTime;
                selectElement.appendChild(option);
            }
        }
    }

    const selectedValue = {!! json_encode($bookings['booking_time']) !!};
    const [hours, minutes] = selectedValue.split(':');
    const hoursNumber = parseInt(hours, 10);
    const ampm = hoursNumber >= 12 ? 'PM' : 'AM';
    const hours12HourFormat = hoursNumber > 12 ? hoursNumber - 12 : hoursNumber;
    selectElement.value = `${String(hours12HourFormat).padStart(2, '0')}:${minutes} ${ampm}`;

    $(".name_field").on("input", function() {
        var inputValue = $(this).val();

        // Remove extra spaces
        var trimmedValue = inputValue.replace(/\s+/g, ' ');

        // Ensure the first character is not a space
        if (trimmedValue.length > 0 && trimmedValue[0] === ' ') {
        trimmedValue = trimmedValue.slice(1); // Remove the leading space
        }

        // Set the input value to the modified value
        $(this).val(trimmedValue);
    });
    var firstOpen = true;
    var time;

    $('.timePicker').datetimepicker({
        useCurrent: false,
        format: "hh:mm A",
        stepping: 30 ,
        icons: {
            up: "tio-up-ui",
            down: "tio-down-ui"
            }
        }).on('dp.show', function() {
        if(firstOpen) {
            time = moment().startOf('day');
            firstOpen = false;
        } else {
            if($(this).val()==""){
                time = "12:00 AM";
            }else{
                time =$(this).val();
            }
        }

        $(this).data('DateTimePicker').date(time);
    });
</script>
<script>

    $("form").on("change", function() {
        $("#booking-submit").prop("disabled", false).css('cursor', 'auto');
    });

    $('#no_of_seat').change(function(){
        $('#no_seats').css('display','none');
        $('#booking-submit').prop("disabled", false).css('cursor', 'auto');
        var total_values = $('#totalSeats').attr('value');
        var get_values = $('#no_of_seat').val();
        if(parseInt(get_values) > parseInt(total_values)){
            $('#booking-submit').prop("disabled", true).css('cursor', 'not-allowed');
            $('#no_seats').css('display','block').text(get_values + ' Seats Not Available');
        }
    });

    $('#location_changes').change(function(){
        $('#location_alert').text("");
        $('#seat_date_alert').text("");
        $('#seat_validate').val('');
    });

    $('#seat_validate').change(function(){
        $('#location_alert').text("");
        $('#seat_date_alert').text("");
        $('#seat_time').val('');
    });

    $('#seat_time').on('blur',function(){
        var selectedOption = $('#location_changes').find("option:selected");
        var dataId = selectedOption.data("id");
        if(dataId === ''){
            $('#location_alert').text("{{\App\CentralLogics\translate('Please select Locations')}}");
            return false;
        }
        var total_seats = $('#no_of_seat').val() !== '' ? $('#no_of_seat').val() : '0';
        var custom_date = $('#seat_validate').val();
        if(custom_date === ''){
            $('#seat_date_alert').text("{{\App\CentralLogics\translate('Please select Date')}}");
            return false;
        }
        var custom_time = this.value;
        fetchData(dataId,custom_date,custom_time,total_seats);
    });

    function fetchData(id, date, time, seats) {

        var url = "{{ route('admin.fetch.data', ['id' => '__id__', 'date' => '__date__', 'time' => '__time__', 'seats' => '__seats__']) }}";
        url = url.replace('__id__', id).replace('__date__', date).replace('__time__', time).replace('__seats__', seats);
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                console.log(response.data);
                if (response.data == null || response.data == 0) {
                    $('#totalSeats').text("{{\App\CentralLogics\translate('No Seats Available')}}").attr('value', '').removeClass("text-success").addClass("text-danger");
                    $('#booking-submit').prop("disabled", true).css('cursor', 'not-allowed');
                    $("#no_of_seat").prop("disabled", true).css('cursor', 'not-allowed').val('');
                } else {
                    $("#no_of_seat,#booking-submit").prop("disabled", false).css('cursor', 'auto');
                    $('#totalSeats').text(response.data + "{{\App\CentralLogics\translate(' Seats Available')}}").attr('value', response.data).removeClass("text-danger").addClass("text-success");
                }
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

</script>

<script>

    $(document).ready(function(){

            var today = new Date();
    var formattedDate = today.toISOString().substr(0, 10);
    document.getElementById("seat_validate").min = formattedDate;

    var maxDate = new Date();
    maxDate.setMonth(today.getMonth() + 2); // Add 2 months to the current month
    var formattedMaxDate = maxDate.toISOString().substr(0, 10);
    document.getElementById("seat_validate").max = formattedMaxDate;
    console.log(today);
    });
</script>
    <script>
        function setLoader(ele, status, text = '', resetText = '') {
            const btn = $(ele);
            var previousEle = $(ele).prev();
            var nextEle = $(ele).next();
            if(previousEle.length > 0 ){
                console.log('try previous element disable');
                $('#confirmBtn').addClass('disabled');
            }
            else{
                console.log('try next element disable');
                $('#rejectBtn').addClass('disabled');
            }
            btn.prop("disabled", status);
            btn.text(text);
            setTimeout(() => {
                btn.text(resetText);
            }, 2000);
            btn.toggleClass("loading", status)
        }
        var today = new Date();
        var formattedDate = today.toISOString().substr(0, 10);
        document.getElementById("seat_validate").min = formattedDate;
    </script>
    @if(Session::has('toastr'))
    <script>
        $(document).ready(function () {
            toastr.{{ Session::get('toastr')['type'] }}('{{ Session::get('toastr')['message'] }}');
        });
    </script>
@endif
@endpush
