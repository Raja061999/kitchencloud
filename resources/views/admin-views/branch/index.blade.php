@extends('layouts.admin.app')

@section('title', translate('Add new branch'))

@push('css_or_js')
<link rel="stylesheet" href="{{asset('assets/admin')}}/css/datetimepicker.min.css">
    <style>
        #location_map_div #pac-input{
            height: 40px;
            border: 1px solid #fbc1c1;
            outline: none;
            box-shadow: none;
            top: 7px !important;
            transform: translateX(7px);
            padding-left: 10px;
        }

    </style>
@endpush

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/branch.png')}}" alt="">
                {{\App\CentralLogics\translate('add_new_branch')}}
            </h2>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h4 class="mb-0 d-flex gap-2 align-items-center">
                    <i class="tio-user"></i>
                    {{\App\CentralLogics\translate('Branch_Information')}}
                </h4>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data" id="branchData">
                    @csrf
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="input-label required">{{translate('name')}}</label>
                                <input type="text" name="name" class="form-control" placeholder="{{ translate('New branch') }}" value="{{ old('name') }}" maxlength="21" oninput="this.value = this.value.replace(/[^A-Za-z]{2,}/g, '');" required>
                            </div>

                            <div class="form-group">
                                <label class="input-label required" for="">{{translate('address')}}</label>
                                <input type="text" name="address" class="form-control" placeholder="{{ translate('Branch Address') }}" value="{{ old('address') }}" maxlength="255" required>
                            </div>

                            <div class="row">
                                <!-- Weekday Timings -->
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="input-label required">{{ translate('Weekday Timings') }}</label>
                                        <div class="row">
                                            <div class="col-md-6 date ">
                                                <label for="weekday_opening_time">{{ translate('Opening Time') }}</label>
                                                <input type="text" name="weekday_opening_time" placeholder="{{ translate('Select Time') }}" class="form-control timePicker" value="{{ old('weekday_opening_time') }}">
                                                <span class="input-group-addon"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="weekday_closing_time">{{ translate('Closing Time') }}</label>
                                                <input type="text" name="weekday_closing_time" placeholder="{{ translate('Select Time') }}" class="form-control timePicker1" value="{{ old('weekday_closing_time') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Weekend Timings -->
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="input-label required">{{ translate('Weekend Timings') }}</label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="weekend_opening_time">{{ translate('Opening Time') }}</label>
                                                <input type="text" name="weekend_opening_time" placeholder="{{ translate('Select Time') }}" class="form-control timePicker" value="{{ old('weekend_opening_time') }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="weekend_closing_time">{{ translate('Closing Time') }}</label>
                                                <input type="text" name="weekend_closing_time" placeholder="{{ translate('Select Time') }}" class="form-control timePicker1" value="{{ old('weekend_closing_time') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="form-group">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <label class="mb-0">{{translate('Branch_Image')}}</label>
                                    <i class="tio-info-outined"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="{{ translate('branch_image_size') }}">
                                    </i>
                                    <small class="text-danger">* ( Ratio 1:1 )</small>
                                </div>
                                <div class="d-flex justify-content-center mt-4">
                                    <div class="upload-file">
                                        <input type="file" name="image" id="customFileEg1" accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*" class="upload-file__input" >
                                        <div class="upload-file__img">
                                            <img width="150" id="viewer" src="{{asset('assets/admin/img/icons/upload_img.png')}}" alt="">
                                        </div>
                                    </div>
                                </div>
                                <p id="file-result" style="color:red;display:flex;justify-content:center;margin-top: 9px;"></p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="input-label required">{{ translate('number') }}</label>
                                <input type="text" name="number" class="form-control" oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)" value="{{ old('number') }}"
                                    placeholder="{{ translate('EX : +88 05454 6446') }}"
                                    required>
                            </div>
                        </div>
                    <div class="col-lg-4">
                            <div class="form-group">
                                <label class="input-label required">{{translate('email')}}</label>
                                <input type="email" name="email" pattern="^(?:\d{10}|(?=.{12,50}$)(?!.*\.{2})[a-zA-Z0-9_][a-zA-Z0-9_.]*[a-zA-Z0-9_]@[a-zA-Z0-9_]+\.[a-zA-Z]{2,})$" oninput="this.value=this.value.replace(/[^A-Za-z0-9\s@._-]+/, '');" class="form-control" value="{{ old('email') }}"
                                       maxlength="50" placeholder="{{ translate('Branch Email') }}"
                                       required>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="input-label required" for="exampleFormControlInput1">{{translate('password')}}
                                    <i class="tio-info-outined"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title='Password must meet the following criteria: At least 1 uppercase letter, 1 lowercase letter, 1 numeric digit, and 1 special character (!@$%&*?)'>
                                    </i>
                                </label>
                                <input type="text" name="password" class="form-control validate-password" placeholder="{{translate('password')}}">
                            </div>
                        <div style="color: red;font-size: small" id="dynamicDivContainer"></div>
                        </div>
                    </div>

                    <h3 class="mt-5">{{\App\CentralLogics\translate('Branch_Location')}}</h3>
                    <hr>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="input-label required" for="">{{translate('latitude')}}
                                    <i class="tio-info-outined"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="{{ translate('Click on the map select your default location') }}">
                                    </i>
                                </label>
                                <input type="number" name="latitude" id="latitude" class="form-control coordinate-input" placeholder="{{ translate('Ex : -132.44442') }}"
                                       maxlength="20" value="{{ old('latitude') }}" step="any"
                                       required>
                            </div>

                            <div class="form-group">
                                <label class="input-label required" for="">{{translate('longitude')}}
                                    <i class="tio-info-outined"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="{{ translate('Click on the map select your default location') }}">
                                    </i>
                                </label>
                                <input type="number" name="longitude" id="longitude" class="form-control coordinate-input" placeholder="{{ translate('Ex : 94.233') }}"
                                       maxlength="20" value="{{ old('longitude') }}" step="any"
                                       required>
                            </div>

                            <div class="form-group">
                                <label class="input-label required" for="">
                                    {{translate('coverage (km)')}}
                                    <i class="tio-info-outined"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="{{ translate('coverage_km') }}">
                                    </i>
                                </label>
                                <input type="number" name="coverage" min="1" max="10" oninput="if(this.value >10) this.value = null;else coverageCharacters(this)"  class="form-control"  placeholder="{{ translate('Ex : 3') }}" value="{{ old('coverage') }}" required>
                            </div>
                        </div>

                        {{-- <div class="col-md-6" id="location_map_div"> --}}
                            {{-- <input id="pac-input" class="controls rounded" data-toggle="tooltip"
                                   data-placement="right"
                                   data-original-title="{{ translate('search_your_location_here') }}"
                                   type="text" placeholder="{{ translate('search_here') }}" />
                            <div id="location_map_canvas" class="overflow-hidden rounded" style="height: 100%"></div> --}}
                        {{-- </div> --}}
                    </div>
                      <h3 class="mt-5">{{\App\CentralLogics\translate('Table Information')}}</h3>
                    <hr>

                   <div class="row" id="tableForm">
                        <div class="col-lg-8">
                            <div class="row row-1">
                                  <div class="form-group col-5">
                                  <label class="input-label required" for="">Tables</label>
                                <input type="text" name="table_name[]" value="" class="form-control" placeholder="Enter table name" maxlength="21" >
                                    </div>
                              <div class="form-group col-5">
                                <label class="input-label required" for="">{{translate('Seats Count')}}</label>
                                <input type="number" name="seat_count[]" value="" class="form-control seat_count"  oninput="if(this.value >10) this.value = null;" placeholder="Enter seat count" id="seat_count">
                            </div>
                            <div class="col-2 mt-5">
                                  </div>

                            </div>
                        </div>
                        <div class="col-lg-3">
                                <a class="btn btn-primary mt-4" id="add_table">Add Table</a>
                        </div>
                    </div>
                    <div class="row" id="append"></div>

                    <div class="d-flex justify-content-end gap-3 mt-3" >
                        <button type="reset" id="reset-button" class="btn btn-secondary">{{translate('reset')}}</button>
                        <button type="submit" class="btn btn-primary">{{translate('submit')}}</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

@endsection

@push('script_2')
    {{-- <script src="https://maps.googleapis.com/maps/api/js?key={{ \App\Model\BusinessSetting::where('key', 'map_api_key')->first()?->value }}&libraries=places&v=3.51"></script> --}}
    <script src="{{asset('assets/admin')}}/js/datetimepicker.min.js"></script>
    <script>


        // $( document ).ready(function() {
        //     function initAutocomplete() {
        //         let myLatLng = {

        //             lat: 23.811842872190343,
        //             lng: 90.356331
        //         };
        //         const map = new google.maps.Map(document.getElementById("location_map_canvas"), {
        //             center: {
        //                 lat: 23.811842872190343,
        //                 lng: 90.356331
        //             },
        //             zoom: 13,
        //             mapTypeId: "roadmap",
        //         });

        //         var marker = new google.maps.Marker({
        //             position: myLatLng,
        //             map: map,
        //         });

        //         marker.setMap(map);
        //         var geocoder = geocoder = new google.maps.Geocoder();
        //         google.maps.event.addListener(map, 'click', function(mapsMouseEvent) {
        //             var coordinates = JSON.stringify(mapsMouseEvent.latLng.toJSON(), null, 2);
        //             var coordinates = JSON.parse(coordinates);
        //             var latlng = new google.maps.LatLng(coordinates['lat'], coordinates['lng']);
        //             marker.setPosition(latlng);
        //             map.panTo(latlng);

        //             document.getElementById('latitude').value = coordinates['lat'];
        //             document.getElementById('longitude').value = coordinates['lng'];


        //             geocoder.geocode({
        //                 'latLng': latlng
        //             }, function(results, status) {
        //                 if (status == google.maps.GeocoderStatus.OK) {
        //                     if (results[1]) {
        //                         document.getElementById('address').innerHtml = results[1].formatted_address;
        //                     }
        //                 }
        //             });
        //         });
        //         // Create the search box and link it to the UI element.
        //         const input = document.getElementById("pac-input");
        //         const searchBox = new google.maps.places.SearchBox(input);
        //         map.controls[google.maps.ControlPosition.TOP_CENTER].push(input);
        //         // Bias the SearchBox results towards current map's viewport.
        //         map.addListener("bounds_changed", () => {
        //             searchBox.setBounds(map.getBounds());
        //         });
        //         let markers = [];
        //         // Listen for the event fired when the user selects a prediction and retrieve
        //         // more details for that place.
        //         searchBox.addListener("places_changed", () => {
        //             const places = searchBox.getPlaces();

        //             if (places.length == 0) {
        //                 return;
        //             }
        //             // Clear out the old markers.
        //             markers.forEach((marker) => {
        //                 marker.setMap(null);
        //             });
        //             markers = [];
        //             // For each place, get the icon, name and location.
        //             const bounds = new google.maps.LatLngBounds();
        //             places.forEach((place) => {
        //                 if (!place.geometry || !place.geometry.location) {
        //                     console.log("Returned place contains no geometry");
        //                     return;
        //                 }
        //                 var mrkr = new google.maps.Marker({
        //                     map,
        //                     title: place.name,
        //                     position: place.geometry.location,
        //                 });
        //                 google.maps.event.addListener(mrkr, "click", function(event) {
        //                     document.getElementById('latitude').value = this.position.lat();
        //                     document.getElementById('longitude').value = this.position.lng();
        //                 });

        //                 markers.push(mrkr);

        //                 if (place.geometry.viewport) {
        //                     // Only geocodes have viewport.
        //                     bounds.union(place.geometry.viewport);
        //                 } else {
        //                     bounds.extend(place.geometry.location);
        //                 }
        //             });
        //             map.fitBounds(bounds);
        //         });
        //     };
        //     initAutocomplete();
        // });
    </script>

    <script>
        function coverageCharacters(input) {
            input.value = input.value.replace(/[^\w\s]/gi, '');
        }
        function readURL(input) {
            if (input.files && input.files[0]) {
            let fileResult = document.getElementById("file-result");
            const fileSize = input.files[0].size;
            const fileMb = fileSize / 1024 ** 2;
            // check file mimes
            const allowedFormats = ["image/jpeg", "image/png"];
            if (!allowedFormats.includes(input.files[0].type)) {
                fileResult.innerHTML = "Invalid file format.Accepted formates jpeg,png only.";
                return false;
            }
            // check file size
            if (fileMb >= 1) {
            fileResult.innerHTML = "Branch image maximum upload size is upto 1MB";
            return false;
            }
            fileResult.innerHTML = "";
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#viewer').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#customFileEg1").change(function () {
            readURL(this);
        });
    </script>
    <script>
        $(document).on("keypress",'#latitude', function(e){
        if (e.which == 43 || e.keyCode == 43) {
                event.preventDefault();
            }
        });

        $(document).on("keypress",'#longitude', function(e){
        if (e.which == 43 || e.keyCode == 43) {
                event.preventDefault();
            }
        });
        $(document).on('ready', function () {
            // INITIALIZATION OF DATATABLES
            // =======================================================
            var datatable = $.HSCore.components.HSDatatables.init($('#columnSearchDatatable'));
            $('#column1_search').on('keyup', function () {
                datatable
                    .columns(1)
                    .search(this.value)
                    .draw();
            });
            $('#column3_search').on('change', function () {
                datatable
                    .columns(2)
                    .search(this.value)
                    .draw();
            });
            // INITIALIZATION OF SELECT2
            // =======================================================
            $('.js-select2-custom').each(function () {
                var select2 = $.HSCore.components.HSSelect2.init($(this));
            });
        });

        var appendCount = 2;
        $(document).ready(function(){
        $('#append'). attr('class',appendCount);
        })
        // Event delegation for delete button clicks
        $(document).on('click', '.delete-btn', function () {
            // Find the closest parent row of the clicked delete button and remove it
            $(this).closest('.row-1').remove();
            let tablecount=$('.row-1').length;
            if(tablecount<25){
                $('#add_table').show();
                return false;
            }
        });
        $('#reset-button').click(function(){
            $('[id="seat-datas"]').remove();
            $('#add_table').show();
        });

        $("#add_table").click(function() {
            let tablecount=$('.row-1').length;
            let currentlength=tablecount+1;
            if(tablecount===25){
            $('#add_table').hide();
                return false;
            }
            var newDiv = $("<div class='row row-1 append" + currentlength + "' id='seat-datas'>" +
                "<div class='col-lg-8'>" +
                "<div class='row'>" +
                "<div class='form-group col-5'>" +
                "<input type='text' name='table_name[]' class='form-control table name mb-0' placeholder='Enter table name' maxlength='21' required>" +
                "</div>" +
                "<div class='form-group col-5'>" +
                "<input type='number' name='seat_count[]' class='form-control seat_count'  oninput='if(this.value >10) this.value = null;' placeholder='Enter seat count' id='seat_count'>" +
                "</div>" +
                "<div class='col-2 mt-1'>"+"<a class='btn btn-outline-danger square-btn delete-btn' href='javascript:'>"+
                    "<i class='tio tio-delete'>"+
                        "</i>"+
                        "</a>"+
                "</div>"+
                "</div>" +
                "</div>" +
                "</div>");
            appendCount++;
            $("#append").before(newDiv);
        });
        $('.delete-btn').click(function(){
                        $("#append").remove();

        })
            // Password-Validation
        $(document).ready(function() {
            $('.validate-password').on('keyup', function() {
                var password = $(this).val();
                var regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[@$!%*?&])(?=.*\d)[A-Za-z@$!%*?&\d]+$/;
                var isValid = regex.test(password);

                if (!isValid) {
                    var errorDiv='';
                    if(hasWhiteSpace(password)){
                        var errorDiv = $('<div class="error-message" style="margin-top: -20px; font-size: 14px;">Please Enter Valid Password Format</div>');
                    }else{
                        errorDiv = $('<div class="error-message" style="margin-top: -20px; font-size: 14px;">Please Enter Valid Password Format</div>');
                    }
                    $('#dynamicDivContainer').html(errorDiv);
                } else {
                    // Remove the error message div if the password is valid
                    $('#dynamicDivContainer').html('');
                }
            });
        });
        function hasWhiteSpace(password) {
            return (/\s/).test(password);
        }
function validateDynamicInputs() {
            let isValid = true;
            $('.seat_count').each(function (index) {
                let seatCountInput = $(this);
                let seatCountInput1 = $(this).attr('class');
                    console.log(seatCountInput1);
            let tableNameInput = $(this).closest('.row-1').find('input[name="table_name[]"]');
                // Check seat count validation
                if (!seatCountInput.val()) {
                    removeErrorMessage(seatCountInput);
                    createErrorMessage(seatCountInput, 'Seat count is required');
                    isValid = false;
                } else if (seatCountInput.val() < 2 || seatCountInput.val() > 10) {
                    removeErrorMessage(seatCountInput);
                    createErrorMessage(seatCountInput, 'Seat count must be between 2 and 10');
                    isValid = false;
                } else {
                    console.log('entered else part')
                    removeErrorMessage(seatCountInput);
                }
                $('#seat_count-error').remove();
                // Check table name validation
                if (!tableNameInput.val()) {
                    createErrorMessage(tableNameInput, 'Table name is required');
                    isValid = false;
                } else if (tableNameInput.val().length > 21) {
                    createErrorMessage(tableNameInput, 'Table name must be 21 characters or less');
                    isValid = false;
                }else if (tableNameInput.val().length < 3) {
                    createErrorMessage(tableNameInput, 'Table name must not be less than 3 charecters ');
                    isValid = false;
                } else {
                    removeErrorMessage(tableNameInput);
                }
            });
            return isValid;
        }
                function createErrorMessage(input, message) {
                            let errorElement = input.next('.error-message');
                            if (errorElement.length === 0) {
                                errorElement = $('<div class="error-message"></div>');
                                errorElement.addClass('error');
                                input.after(errorElement);
                            }
                            errorElement.text(message);
                            input.addClass('error');
                        }
                function removeErrorMessage(input) {
                            let errorElement = input.next('.error-message');
                            errorElement.remove();
                            input.removeClass('error');
                        }
                        $('#branchData').on('submit',function(){
                            validateDynamicInputs();
                        });
        $("#branchData").validate({
            rules: {
                'name': {
                    required: true,
                        minlength: 3,
                },
                'address':{
                    required: true,
                },
                'email':{
                    required: true,
                    email: true,
                },
                'weekday_opening_time':{
                    required: true,
                },
                'weekday_closing_time':{
                    required: true,
                },
                'weekend_opening_time':{
                    required: true,
                },
                'weekend_closing_time':{
                    required: true,
                },
                'latitude':{
                    required: true,
                },
                'longitude':{
                    required: true,
                },
                'coverage':{
                    required: true,
                    maxlength: 10,
                    minlength: 1,
                },
                'number':{
                    required: true,
                    maxlength: 10,
                },
                'password':{
                    required: true,
                    maxlength:15,
                    minlength:8
                },
                'image':{
                    required: true,
                }
            },
            messages: {
                'name': {
                        required: "Please enter name",

                },
                  'address':{
                 required:"Please enter address",
            },
                'email':{
              required: "Please enter email",
                // regex: /^(?!.*\.com\.com$)/i'
            },
             'weekday_opening_time':{
                required:'Please enter weekday opening time.',
            },
             'weekday_closing_time':{
                 required: 'Please enter weekday closing time',
            },
            'weekend_opening_time':{
                 required: 'Please enter weekend opening time',
            },
             'weekend_closing_time':{
                 required:'Please enter weekend closing time',
            },
            'latitude':{
                required:'Please enter latitude',
            },
             'longitude':{
                required:'Please enter longitude',
            },
            'coverage':{
                 required:'Please enter coverage',
                 maxlength:"maximum coverage km is 10",
                 minlength:"minimum coverage km is 1",
            },
             'number':{
                 required:"please enter number",
                  maxlength:"please enter valid number",
            },
            'password':{
                  required:"Please enter password",
                  maxlength:"The password should not exceed 15 characters.",
                  minlength:"The password should be 8 to 15 characters"



                },
                'image':{
                    required:"please upload image",
                },
            },
            submitHandler: function(form, event) {
                event.preventDefault();
                let formData = new FormData(form);
                formData.append('image', $('input[type=file]')[0].files[0]);
                console.log(formData)
                console.log('validation '+validateDynamicInputs())
                if ($(form).valid() && validateDynamicInputs()) {
                    $.ajax({
                        url: "{{route('admin.branch.store')}}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                        },
                        cache: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);
                            if(response){
                                console.log(response);
                                toastr.success(response.res, {
                                CloseButton: true,
                                ProgressBar: true
                            });
                            setTimeout(() => {
                                window.location.href="../branch/list"
                            }, 2000);
                            }
                        },
                        error: function (error) {
                            let err=error.responseJSON.errors;
                            $.each( err, function( key, value ) {  toastr.error(value, {
                                CloseButton: true,
                                ProgressBar: true
                                });
                            });
                        }
                    });
                }
            }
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
            },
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
 //trial version
$('.timePicker1').datetimepicker({
    useCurrent: false,
    format: "hh:mm A",
    stepping: 30,
    icons: {
        up: "tio-up-ui",
        down: "tio-down-ui"
    },
    minDate: moment().startOf('day').add(30, 'minutes'), // Set the minimum date to start at 12:30 AM
    maxDate: moment().endOf('day') // Set the maximum date to end at 11:59:59 PM
}).on('dp.show', function () {
    if (firstOpen) {
        time = moment().startOf('day').add(30, 'minutes'); // Set the initial time to 12:30 AM
        firstOpen = false;
    } else {
        if ($(this).val() == "") {
            time = "12:30 AM";
        } else {
            time = $(this).val();
        }
    }

    $(this).data('DateTimePicker').date(time);
});
    </script>
@endpush
