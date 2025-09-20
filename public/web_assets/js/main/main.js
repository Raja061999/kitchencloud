/*================================================================================ */
// dynamic copyright year
// document.getElementById("year").innerHTML = new Date().getFullYear();
/*================================================================================ */
// rsnform_box
let seatCount;
function reservenowSiderForm() {
    $(".set_rsnform_box").html(`
        <div class="">
        <div class="rsnform_box-inner pos_relative ">
          <div class="side_tree">
            <img src="${root_path}/images/others/empty_tee.png" class="img-fluid tree_img" alt="" />
          </div>
          <svg width="40px" height="40px" viewBox="0 0 40 40" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"  class="rsnow_close">
          <!-- Generator: Sketch 47.1 (45422) - http://www.bohemiancoding.com/sketch -->
          <title>close</title>
          <desc>Created with Sketch.</desc>
          <defs/>
          <g id="Assets" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
              <g id="close" fill-rule="nonzero" fill="#FFFFFF">
                  <g id="cancel" transform="translate(2.000000, 2.000000)">
                      <path fill="#ff9d00"  d="M18,0 C8.05884677,0 0,8.05884677 0,18 C0,27.9411532 8.05884677,36 18,36 C27.9411532,36 36,27.9411532 36,18 C35.9884597,8.0636371 27.9363629,0.0115403226 18,0 Z M18,34.8387097 C8.70024194,34.8387097 1.16129032,27.2997581 1.16129032,18 C1.16129032,8.70024194 8.70024194,1.16129032 18,1.16129032 C27.2997581,1.16129032 34.8387097,8.70024194 34.8387097,18 C34.8284758,27.2955484 27.2955484,34.8284758 18,34.8387097 Z" id="Shape"/>
                      <path fill="#ff9d00"  d="M26.2114839,9.78851613 C25.9847419,9.56184677 25.6171935,9.56184677 25.3904516,9.78851613 L18,17.1789677 L10.6095484,9.78851613 C10.3867984,9.55785484 10.0191774,9.55146774 9.78851613,9.77421774 C9.55785484,9.99696774 9.55146774,10.3645887 9.77421774,10.59525 C9.7788629,10.6001129 9.78365323,10.6048306 9.78851613,10.6095484 L17.1789677,18 L9.78851613,25.3904516 C9.55785484,25.6132742 9.55146774,25.9808226 9.77429032,26.2114839 C9.9971129,26.4421452 10.3646613,26.4485323 10.5953226,26.2257097 C10.6001855,26.2210645 10.6049032,26.2162742 10.6095484,26.2114839 L18,18.8210323 L25.3904516,26.2114839 C25.6211129,26.4343065 25.9886613,26.4279194 26.2114839,26.1972581 C26.4288629,25.9722581 26.4288629,25.6154516 26.2114839,25.3904516 L18.8210323,18 L26.2114839,10.6095484 C26.4381532,10.3828065 26.4381532,10.0152581 26.2114839,9.78851613 Z" id="Shape"/>
                  </g>
              </g>
          </g>
          </svg>
          <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12 col-sm-12" id="fnl_msg">
            <div id="first_frm">
              <h4>Let us serve you better</h4>
              <p>Skip the queue. Reserve your table with us now and give your tummy a yummy treat.</p>
              <form class="" id="reserve_now">
                <div class="row">
                  <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 mt-4">
                    <label class="lbl-mb" for="location">Locations</label>
                    <select id="location" name="location" class="form-select cus_formselect_control" >
                      <option>Select location</option>
                    </select>
                    <p class="error"></p>
                  </div>
                  <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 field_mt">
                    <div class="d-flex align-items-center lbl-mb">
                      <label class="me-2" for="date">Date</label>
                      <div>
                      <button type="button" class="btn lablel_btn btn-sm border_active_btn me-2 today target day_btn">Today</button>
                      <button type="button" class="btn lablel_btn btn-sm border_active_btn tomorrow target day_btn">Tomorrow</button>
                      </div>
                    </div>
                    <input type="text" id="seatDate" name="booking_date" class="form-select book-date cus_formselect_control" placeholder="Select a date">
                    <p class="date-error error"></p>
                  </div>

                </div>
                <div class="row mt-4">

                  <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 field_mt">
                    <div class="d-flex align-items-center lbl-mb">
                      <label class="me-2" for="date">Time</label>
                      <div>
                        <button type="button" class="btn lablel_btn btn-sm border_active_btn me-2 target time_btn" id="lunchBtn">Lunch</button>
                        <button type="button" class="btn lablel_btn btn-sm border_active_btn target time_btn" id="dinnerBtn">Dinner</button>
                      </div>
                    </div>
                    <select id="seat_time" name="booking_time" class=" book-time form-select cus_formselect_control" >
                      <option>Select Time</option>
                    </select>
                    <p class="time-error error"></p>
                  </div>
                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-12 mt-4">
                        <div class="dinning">
                                <label class="lbl-mb" for="seats">Seats</label>
                            <div class="dinning-style hide-dine">
                                <img src="${root_path}/images/others/dinning.svg" class="dinning-img" alt="Dinning">
                                <span class="view_seat" id="available">10</span>
                            </div>
                        </div>
                                <input type="text" class="form-control cus_forminput_control" id="seats" name="seats" placeholder="Enter required seats" oninput="this.value=this.value.replace(/[^0-9]/g, '');" maxlength="3">
                                <p class="error"></p>
                    </div>
                </div>
                    <div class="row mt-4">
                    <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-8 col-sm-12 field_mt">
                            <label class="lbl-mb " for="any">Like to Customize anything?</label>
                            <select name="special" id="timing" class="form-select cus_formselect_control">
                                <option value="" selected>Select an Option</option>
                                <option value="wifi">Provide free and fast Wi-Fi</option>
                                <option value="vegan">Offer vegan menu options</option>
                                <option value="gluten-free">Offer gluten-free menu options</option>
                                <option value="kids-menu">Have a kids' menu</option>
                                <option value="happy-hour">Offer a happy hour</option>
                            </select>
                            <p class="error"></p>
                    </div>
                        <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-12 field_mt align-self-start">
                                <label class="lbl-mb" for=""></label>
                                <button type="button" class="btn common_btn common_btn_center border_active_btn" id="reserve">Reserve</button>
                    </div>
                </div>
              </form>
            </div>
            <div class="anim_txt">
              <div id="frm2">
                <h4>Let us serve you better</h4>
                <p>Skip the queue. Reserve your table with us now and give your tummy a yummy treat.</p>
                <div class="mt-md-mt-5 mt-4">Name</div>
                  <input type="text" class="form-control cus_input email mt-3 validate-required" placeholder="Type here" id="userName" name="name" maxlength="21" oninput="removeNumbers(this)">
                <div class="mt-md-mt-5 mt-4">Email or Mobile Number </div>
                  <input type="text" class="form-control cus_input email mt-3" placeholder="Type here" id="userEmail" name="email_or_phone" maxlength="50" oninput="removeSpaces(this)">
                  <input type="hidden" name="bookingID" id="bookingID">
                  <div class='mt-md-mt-5 mt-2 otp_dnon'>
                  <a href="#" class="text-warning d-none d-block resentCounter">You can avail resend OTP after <span class="counter text-secondary">00:<span class="counterSeconds text-secondary"></span></span></a>
                  <a href="#" class="text-warning d-block resentBtn">Resend OTP</a>
                  <label>Enter OTP </lable>
                  <div class='mt-md-mt-4 mt-3'>
                  <input class='otp_inputs' type='text' maxlength='1' id="otp1" />
                  <input class='otp_inputs' type='text' maxlength='1' id="otp2" />
                  <input class='otp_inputs' type='text' maxlength='1' id="otp3" />
                  <input class='otp_inputs' type='text' maxlength='1' id="otp4"/>
                  </div>
                  <div class="otp-required"></div>
                                    </div>
                  <button type="button"  class="btn common_btn common_btn_center mt-md-5 mt-5  float-xl-start" id="backBtn">Back</button>
                  <button type="submit" data-btnState="booking" class="btn common_btn common_btn_center mt-md-5 mt-5 otp_btn float-xl-end" id="getOtp">GET OTP
                    <div class="loader"></div>
                  </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    `);
    //branch show api
    $.ajax({
        url: `${route_path}/api/v1/banners/branch_Details`,
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        },
        method: "GET",
        dataType: "json",
        async: "true"
    })
        .then(res => {
            let location = res.data.map(locations => {
                return `<option value="${locations.id}+${locations.name}">${locations.name}</option>`;
            });
            $("#location").append(location);
            let stored_data = JSON.parse(sessionStorage.getItem("reserve"));
            if (stored_data && stored_data.location != "") {
                $("#location").val(stored_data?.location);
                $("#seats").val(stored_data?.seats);
                $("#timing").val(stored_data?.special);
                $("#seatDate").val(stored_data?.booking_date);
                 $("#seat_time").val(stored_data?.booking_time);
                $("#userName").val(stored_data?.name);
                $("#userEmail").val(stored_data?.email_or_phone);

                if (halfValidate()) {
                    locationBranch();
                }
            }
        })
        .fail((jqXHR, textStatus, errorThrown) => {
            console.error("Error: " + jqXHR.responseJSON);
        });

    //date and timepicker and validation
    $(document).ready(function() {
        today = new Date().toISOString().split("T")[0];
        var tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        // today and tomorrow

        var currentDate = new Date();
        var currentHour = currentDate.getHours();
        if (currentHour < 10) currentHour = "0" + currentHour;
        var currentMinute = currentDate.getMinutes();
        var currentTime = currentHour + ":" + currentMinute;
        // todaySelect();

        $("#location").on("change", function () {
            setTimeout(() => {
                timeSelect.find("option:not(:first)").remove();
                if ($('.today.active').length > 0 || $('.tomorrow.active').length > 0) {
                    $('.today.active, .tomorrow.active').removeClass('active');
                }
                $(".lbl-mb[for='seats']").text("Seats");
                $(".dinning-style").addClass("hide-dine");
                $(".time_btn").removeClass("active");
                $("#lunchBtn").prop("disabled", false);
                $("#dinnerBtn").prop("disabled", false);
                $("#seat_time").prop("disabled", false);
                $(".time-error").text(" ")
                $("#available").text("");
                $("#seats").val("");
                $("#seatDate").val("");
            }, 100);
        });


        $("#seat_time").on("change", function () {
            $("#seats").val("");
            var dinningStyle = $(".dinning-style");
            $(".lbl-mb[for='seats']").fadeOut(200, function() {
                $(this).text("Available Seats").fadeIn(200);
            });
            dinningStyle.removeClass("hide-dine");
            if (!dinningStyle.hasClass("hide-dine")) {
                $("#seats").trigger("focus");
            }
        })


        $(".day_btn").on("click", function() {
            timeSelect.find("option:not(:first)").remove();
            $(".time_btn").removeClass("active");
        });

        $(".today").on("click", function() {
            var val=$('#location').val();
            if(val=='Select location'){
                $("#location").next(".error").css("opacity", "1").text("Select location");
            }
            // checkToday()
            var today = new Date().toISOString().split("T")[0];
            // $('input[name="booking_date"]').val(formatDate(today));
            changeDate("today");
            $(".date-error").text("");
            todayClicked = true
            dinnerClicked = false
            if (halfValidate()) {
                locationBranch();
            }
            $(".today").addClass("active");
            $(".tomorrow").removeClass("active");
        });

        $(".tomorrow").on("click", function () {
            $("#seat_time").next(".error").css("opacity", "0").text("");
            var val=$('#location').val();
            if(val=='Select location'){
                $("#location").next(".error").css("opacity", "1").text("Select location");
            }
            todayClicked = false
            var tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            var tomorrowDate = tomorrow.toISOString().split("T")[0];
            let d = formatDate(tomorrowDate).toString();
            changeDate(d);
            // $('#seatDate').val(formatDate(tomorrowDate));
            $("#lunchBtn").prop("disabled", false);
            $(".date-error").text("");
            // checkToday();
            if (halfValidate()) {
                locationBranch();
            }
            $(".today").removeClass("active");
            $(".tomorrow").addClass("active");
        });
        //on click for SeatDate
        $('#seatDate').on('click',function(){
            var val=$('#location').val();
            if(val=='Select location'){
                $("#location").next(".error").css("opacity", "1").text("Select location");
            }
        });

        //lunch and dinner
        $("#lunchBtn").on("click", function() {
            var val=$('#location').val();
            var date_value=$('#seatDate').val();
            if(val=='Select location'){
                $(".day_btn").removeClass("active");
                $("#location").next(".error").css("opacity", "1").text("Select location");
                $("#seatDate").val('').next(".error").css("opacity", "1").text("Field is required");
            }
            if(date_value==""){
                $("#seatDate").next(".error").css("opacity", "1").text("Field is required");
            }
            updateTimeSlots(slots.data, "lunch");
            lunchClicked = true;
            dinnerClicked = false
            if (halfValidate()) {
                locationBranch();
            }
        });
        $("#dinnerBtn").on("click", function() {
            var val=$('#location').val();
            var date_value=$('#seatDate').val();
            if(val=='Select location'){
                $(".day_btn").removeClass("active");
                $("#location").next(".error").css("opacity", "1").text("Select location");
                $("#seatDate").val('').next(".error").css("opacity", "1").text("Field is required");
            }
            if(date_value==""){
                $("#seatDate").next(".error").css("opacity", "1").text("Field is required");
            }
            updateTimeSlots(slots.data, "dinner");
            dinnerClicked = true;
            if (halfValidate()) {
                locationBranch();
            }
        });


        $(".day_btn").on("click", function(e) {
            $('.error').text("");
            $(".day_btn").removeClass("active");
            $(this).addClass("active");
        });

        $(".time_btn").on("click", function(e) {
            $(".time_btn").removeClass("active");
            $(this).addClass("active");
        });


        var timeSelect = $("#seat_time");

        // Function to update the time slots without removing the first option
        function updateTimeSlots(data, mealType) {
            // Clear existing options except the first option
            timeSelect.find("option:not(:first)").remove();

            var timeSlotsToAppend =
                mealType === "lunch"
                    ? data.lunchTimeSlots
                    : data.dinnerTimeSlots;

            $.each(timeSlotsToAppend, function(index, timeSlot) {
                var option = $("<option>", {
                    value: timeSlot,
                    text: timeSlot
                });

                // Check if the current timeSlot is in the disabledSlots array
                if (data.pastTimeSlots.includes(timeSlot)) {
                    if (data.bookedtimeSlotList.includes(timeSlot)) {
                        option.css("display", "none");
                    } else {
                        option.css("display", "none");
                    }
                } else if (data.bookedtimeSlotList.includes(timeSlot)) {
                    option.prop("disabled", true);
                    // option.attr("title", 'No seats');
                    option.text(timeSlot   + " (Seats not available)");
                }
                timeSelect.append(option);
            });
        }

        const today_date = new Date();
        const lastDayOfMonth = new Date(
            today_date.getTime() + 29 * 24 * 60 * 60 * 1000
        );

        flatpickr("#seatDate", {
            dateFormat: "d-m-Y",
            theme: "light",
            minDate: "today",
            maxDate: lastDayOfMonth,
            onClose: function(selectedDates, dateStr, instance) {
                if (!dateStr) {
                    $(".date-error").text("Field is required");
                } else if (dateStr < currentDate) {
                    $(".date-error").text("Inavalid date");
                } else {
                    // todaySelect();
                    $(".date-error").text("");
                }
                let todayDate = new Date();
                let tomorrowDate = new Date(todayDate);
                tomorrowDate.setDate(tomorrowDate.getDate() + 1);

                function formatDay(date) {
                    let day = date.getDate();
                    let month = date.getMonth() + 1; // Months are 0-based
                    let year = date.getFullYear();
                    // Add leading zeros if needed
                    if (day < 10) {
                        day = "0" + day;
                    }
                    if (month < 10) {
                        month = "0" + month;
                    }
                    return day + "-" + month + "-" + year;
                }
                let todayDateISO = formatDay(todayDate);
                let tomorrowDateISO = formatDay(tomorrowDate);

                $(".today").removeClass("active");
                $(".tomorrow").removeClass("active");
                if (dateStr === todayDateISO) {
                    // todaySelect(currentTime);
                    $(".today").addClass("active");
                } else if (dateStr === tomorrowDateISO) {
                    $(".tomorrow").addClass("active");
                }
            },
            onValueUpdate: function(selectedDates, dateStr, instance) {
                newToday = formatDate(today)
                if (dateStr === newToday ) {
                    dateTr = true
                } else {
                    dateTr = false
                    dinnerClicked= false
                }
            },
        });

        function changeDate(today_string) {
            flatpickr("#seatDate", {
                dateFormat: "d-m-Y",
                theme: "light",
                minDate: "today",
                maxDate: lastDayOfMonth,
                defaultDate: today_string,
                onClose: function(selectedDates, dateStr, instance) {
                    let newToday = formatDate(today)
                    let nextDay = formatDate(tomorrow.toISOString().split("T")[0])
                    if (dateStr === newToday ) {
                        todayClicked = true;
                        $(".today").addClass("active");
                        $(".tomorrow").removeClass("active");
                    } else if (nextDay == dateStr) {
                        todayClicked = false
                        $(".today").removeClass("active");
                        $(".tomorrow").addClass("active");
                    }
                else {
                        $(".today").removeClass("active");
                        $(".tomorrow").removeClass("active");
                        todayClicked = false
                        dinnerClicked= false
                    }
                }
            });
        }
    });
}
reservenowSiderForm();
//inside screens for reserve now form slider
function reserveformAnim() {
    var anpair = $(".anim_txt").closest("#fnl_msg");
    if (anpair.hasClass()) {
        $("#fnl_msg").addClass("animparent");
        anpair.removeClass("animparent");
    } else {
        anpair.addClass("animparent");
    }
}
/*================================================================================ */
// start javasscript scroll animation
jQuery(function($) {
    // Function which adds the 'animated' class to any '.animatable' in view
    var doAnimations = function() {
        // Calc current offset and get all animatables
        var offset = $(window).scrollTop() + $(window).height(),
            $animatables = $(".animatable");
        // Unbind scroll handler if we have no animatables
        if ($animatables.length == 0) {
            $(window).off("scroll", doAnimations);
        }
        // Check all animatables and animate them if necessary
        $animatables.each(function(i) {
            var $animatable = $(this);
            if ($animatable.offset().top + $animatable.height() - 20 < offset) {
                $animatable.removeClass("animatable").addClass("animated");
            }
        });
    };
    // Hook doAnimations on scroll, and trigger a scroll
    $(window).on("scroll", doAnimations);
    $(window).trigger("scroll");
});
// home page our spacial menu card overlay
$("body").on("click", ".info_n_close_btn", function() {
    var x = $(this).closest(".special_one");
    if (x.hasClass("moreDetails")) {
        x.removeClass("moreDetails");
    } else {
        $(".special_one").removeClass("moreDetails");
        x.addClass("moreDetails");
    }
});
/*================================================================================ */
// while touch body close the nav bar
$(function() {
    $(document).click(function(event) {
        var clickover = $(event.target);
        var _opened = $(".navbar-collapse").hasClass(
            "navbar-collapse nav-list collapse show"
        );
        if (_opened === true && !clickover.hasClass("navbar-toggler")) {
            $("button.navbar-toggler").click();
        }
    });
});
/*================================================================================ */
/*=========================== */
const halfValidate = () => {
    let dateSelect = $("#seatDate");
    let locationSelect = $("#location");
    let timeSelect = $("#seat_time");
    let fieldRequired = "Field is Required";
    if (dateSelect.val() == "") {
        dateSelect.on("input", function() {
            let seatDate = $(this).val(),
                seatDateError = $(this).next(".error");
            if (seatDate === "") {
                seatDateError.text(fieldRequired).css("opacity", "1");
            } else {
                seatDateError.css("opacity", "0");
            }
        });
    }
    locationSelect.on("change", function() {
        let errorElement = locationSelect.next(".error");
        errorElement
            .text(fieldRequired)
            .css(
                "opacity",
                locationSelect.val() !== "Select location" ? "0" : "1"
            );
        if (locationSelect.val() != "Select location") {
            $("#seats").next(".error").css("opacity", "0").text("Select location");
            $("#seatDate").next(".error").css("opacity", "0").text("");
            $("#seat_time").next(".error").css("opacity", "0").text("");
        }
    });

    $("#seats").keyup(function() {
        let errorElement = locationSelect.next(".error");
        var val = $("#location").val();
        if (val == "Select location") {
            errorElement.css("opacity", "1").text("Select location");
            $("#seatDate").next(".error").css("opacity", "1").text("Field is required");
            $("#seat_time").next(".error").css("opacity", "1").text("Field is required");
        }
    });
    if (timeSelect.val() == "") {
        timeSelect.on("input", function() {
            let seatDate = $(this).val(),
                seatDateError = $(this).next(".error");
            if (seatDate === "") {
                seatDateError.text(fieldRequired).css("opacity", "1");
            } else {
                seatDateError.css("opacity", "0");
            }
        });
    }
    if (locationSelect.val() && dateSelect.val() && timeSelect.val() !="" && !locationSelect.val().toLowerCase().includes("select location")) {
        return true;
    } else {
        return false;
    }
};
function validateForm() {
    halfValidate();
    let noRegEp = /^[0-9]*$/,
        enterValidNo = "Enter Valid Number",
        fieldRequired = "Field is Required",
        seatCheckStart = "Only ";
         seatCheckEnd = " Left";
    let seatsInput = $("#seats");
    let timingSelect = $("#seat_time");
    seatsInput.on("input", function() {
        let myTx = seatsInput.val();
        let errorElement = seatsInput.next(".error");
        if (noRegEp.test(myTx) || myTx === "") {
            errorElement.css("opacity", "0");
        } else {
            errorElement.text(enterValidNo).css("opacity", "1");
        }
        if (myTx === "" || myTx == 0) {
            errorElement.css("opacity", "1").text(fieldRequired);
        } else if (seatCount !== "" && myTx > seatCount) {
            errorElement.css("opacity", "1").text(seatCheckStart + seatCount + seatCheckEnd);
        }
    });
    timingSelect.on("change", function() {
        let errorElement = timingSelect.next(".time-error");
        errorElement
            .text(fieldRequired)
            .css("opacity", timingSelect.val() !== "Select Time" ? "0" : "1");
    });

    let seatsErrorElement = seatsInput.next(".error");

    let timingErrorElement = timingSelect.next(".time-error");

    if (seatsErrorElement.css("opacity") === "0" && timingErrorElement.css("opacity") === "0") {
        $("#first_frm").hide();
        $("#frm2").show();
        reserveformAnim();
    }
}
validateForm();
// sending of date,time and location in a function to get seatCount
const locationBranch = () => {
    const loc = $("#location").val();
    const values = loc.split("+");
    const location = {
        id: values[0],
        name: values[1]
    };
    const date = $("#seatDate").val();
    let time = $("#seat_time").val();
    if (time == "Select Time") {
        time = "";
    }

    const jsonData = {
        location: location.name,
        branch_id: location.id,
        booking_date: date,
        booking_time: time
    };
    $.ajax({
        url: `${route_path}/api/v1/banners/branch_seat_show`,
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        },
        method: "POST",
        data: jsonData,
        success: function(response) {
            if (response.data.balance_seat) {
                seatCount = response.data.balance_seat;
                if (response.data.balance_seat == "Seat Count Empty") {
                    seatCount = response.data.balance_seat;
                } else if (seatCount === undefined || null) {
                    seatCount = "";
                    $("#available").text(seatCount);
                } else {
                    $("#available").text(seatCount);
                }
            } else {
                seatCount = "";
                if(seatCount=== "") {
                    $(".dinning-style").addClass("hide-dine")
                }
                $("#available").text(seatCount);
                slots = response;
                if (todayClicked) {
                    const { data } = slots || {};
                    const lunchTime = (data && data.lunchTimeSlots) || [];
                    const dinnerTime = (data && data.dinnerTimeSlots) || [];
                    const lunchLastElement = lunchTime.length ? convertTo24HourClock(lunchTime[lunchTime.length - 1]) : null;
                    const dinnerLastElement = dinnerTime.length ? convertTo24HourClock(dinnerTime[dinnerTime.length - 1]) : null;
                    const currentTime = getCurrentTime24Hour();
                    // const currentTime = "12:00";
                    $("#seat_time").next(".error").css("opacity", "0").text("");
                    if ((lunchLastElement && currentTime > lunchLastElement || lunchLastElement==null) && (dinnerLastElement && currentTime > dinnerLastElement || dinnerLastElement==null)) {
                        //$(".time-error").html("No Seats Available Lunch and Dinner")
                        if (date != "") {
                            //$(".time-error").text("")
                            $("#seat_time").next(".error").css("opacity", "1").text("No Seats Available For Lunch and Dinner");

                        }
                        $("#lunchBtn").prop("disabled", true);
                        $("#seat_time").prop("disabled", true);
                        $("#dinnerBtn").prop("disabled", true);
                        //alert("dkdkdkdk");

                    } else if ((lunchLastElement && currentTime > lunchLastElement) || lunchLastElement == null) {
                        let date = $("#seatDate").val();
                        if (date!="") {
                            //$(".time-error").html("No Seats Available Lunch")
                            $("#seat_time").next(".error").css("opacity", "1").text("No Seats Available Lunch");

                        }
                        $("#lunchBtn").prop("disabled", true);
                        $("#seat_time").prop("disabled", true);
                        $("#dinnerBtn").prop("disabled", false);
                        $("#seat_time").prop("disabled", true);
                        if (dinnerClicked) {
                            $("#seat_time").prop("disabled", false);
                            $(".time-error").html(" ")
                        }
                    } else {
                        $("#lunchBtn, #dinnerBtn, #seat_time").prop("disabled", false);
                    }
                } else {
                    $(".error").text("");
                    $("#lunchBtn, #dinnerBtn, #seat_time").prop("disabled", false);
                }
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error(jqXHR.responseJSON);
        }
    });
};
$("#seatDate").on("change", function() {
    var val = $('#location').val();
    $("#seat_time").next(".error").css("opacity", "0").text("");
    if(val=='Select location'){
        $("#location").next(".error").css("opacity", "1").text("Select location");
    }
let time= $("#seat_time").val();
    let available = $("#available").text();
    let seats = $("#seats").val();
    if(time!=""){
        $("#seat_time").html("<option>Select Time</option>");
        $('#lunchBtn').removeClass('active');
        $('#dinnerBtn').removeClass('active');
    }
    if(available!=""){
        $("#available").val('');
    }
    if(seats!=""){
        $("#seats").val('');

    }
});
//calling of locationBranch() onChange of date,time and location
$("#location,#seatDate,#seat_time").on("change", function() {
    if (halfValidate()) {
        locationBranch();
    }
});


//animating
$(document).ready(function() {
    $("#frm2").hide();
    $("body").on("click", ".reservenow", function() {
        var x = $(".rsnform_box-inner").closest(".rsnform_box");
        if (x.hasClass("boxslide")) {
            // $(".rsnform_box").show();
            // x.removeClass("boxslide");
            // $("html").removeClass("reserve_now_scroll");
        } else {
            $(".rsnform_box").removeClass("boxslide");
            x.addClass("boxslide");
            $("html").addClass("reserve_now_scroll");
        }
    });
    $("body").on("click", ".rsnow_close", function() {
        var x = $(".rsnform_box-inner").closest(".rsnform_box");
        $(".rsnform_box").show();
        x.removeClass("boxslide");
        $("html").removeClass("reserve_now_scroll");
    });

    //onclick validation of first form
    $("body").on("click", "#reserve", function() {
        var today = new Date().toISOString().split("T")[0];
        let noRegEp = /^[0-9]*$/,
            enterValidNo = "Enter Valid Number",
            fiedRequired = "Field is Required",
            seatsTx = $("#seats").val(),
            reserveDate = $("#seatDate").val(),
            reserveTime = $("#seat_time").val(),
            mySeatsThis = $("#seats").next(".error"),
            Branchlocation = $("#location").val(),
            locLogic = $("#location").val() !== "Select location",
            timLogic = $("#timing").val() !== "Select Time";
        let seatsTxTest = noRegEp.test(seatsTx) || seatsTx == "";
        if (seatsTxTest) {
            mySeatsThis.css("opacity", "0");
        } else if (noRegEp.test(seatsTx)) {
            mySeatsThis.text(enterValidNo).css("opacity", "1");
        }
        if(reserveTime!="Select Time"){
            $("#seat_time").next(".error").css("opacity", "0").text("");
        }else{
            $("#seat_time").next(".error").css("opacity", "1").text("Field is required");
        }
        if(reserveDate!=""){
            $("#seatDate").next(".error").css("opacity", "0").text("");
        }else{
            $("#seatDate").next(".error").css("opacity", "1").text("Field is required");
        }
        if (seatsTx == "" || seatsTx == "0") {
            mySeatsThis.css("opacity", "1").text(fiedRequired);
        } else if (seatCount === "" && locLogic && reserveDate !== "") {
            mySeatsThis
                .css("opacity", "1")
                .text("Select time");
        }
        else if (seatsTx > seatCount && seatCount !=="") {
            mySeatsThis
                .css("opacity", "1")
                .text("Available Seats:" + seatCount);
        }
        $("#location")
            .next(".error")
            .text(fiedRequired)
            .css("opacity", locLogic ? "0" : "1");
        $("#timing")
            .next(".error")
            .text(fiedRequired)
            .css("opacity", timLogic ? "0" : "1");
        if (reserveDate == "") {
            $(".date-error").text("Field is required");
        } else if (reserveDate < formatDate(today)) {
            $(".date-error").text("Invalid date");
        } else {
            $(".date-error").text("");
        }
        if(reserveDate == "" || Branchlocation == "") {
            $(".time-error").text("Select Location and Date");
        }else if(reserveDate != "" && Branchlocation != "" && !(dinnerClicked || lunchClicked)) {
            $(".time-error").text("Select Lunch or Dinner");
        }else if (!(dinnerClicked || lunchClicked)) {
            $(".time-error").text("Select Lunch or Dinner");
        } else if (reserveTime == "" || "Select time") {
            $(".time-error").text("Pick a time");
        } else {
            $(".time-error").text("");
        }
        let myLogic =
            seatsTx !== ""
            && seatsTx !== "0"
            && noRegEp.test(seatsTx)
            && locLogic
            && timLogic
            && (dinnerClicked || lunchClicked)
            && !(reserveTime === "Select time")
            && seatsTx <= seatCount;

        //if all conditions are true goes to form 2
        if (myLogic) {
            var loc = $("#location").val();
            var values = loc.split("+");
            var location = {
                id: values[0],
                name: values[1]
            };
            const userData = JSON.parse(sessionStorage.getItem("reserve"));
            const jsonObject = {
                ...userData,
                location: loc,
                branch_id: location.id,
                booking_date: $("#seatDate").val(),
                booking_time: $("#seat_time").val(),
                seats: $("#seats").val(),
                special: $("#timing").val(),
                available: $("#available").text()
            };

            const jsonString = JSON.stringify(jsonObject);
            sessionStorage.setItem("reserve", jsonString);
            $("#first_frm").hide();
            $("#frm2").show();
            reserveformAnim();
        }
    });
    // $("body").on("input", ".otp_inputs", function() {
    //     if (this.value.length == this.maxLength) {
    //         $(this)
    //             .next(".otp_inputs")
    //             .focus();
    //     }
    // });
});

//validation rules for second form
var validationRules = {
    userName: {
        required: true,
        errorMessage: "Please enter your name.",
        regex: /^[a-zA-Z\s]+$/
    },
    userEmail: {
        required: true,
        errorMessage: "Please enter a valid email address or phone number.",
        regex: /^(?:[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}|(?:\+\d{1,2}\s?)?\(?\d{1,4}\)?[\s.-]?\d{1,12})$/,
    }
};
$("#userName, #userEmail").on("keyup", function() {
    var field = $(this).attr("id");
    $("#" + field)
        .next(".error-message")
        .remove();
    var value = $("#" + field)
        .val()
        .trim();
    var rules = validationRules[field];
    if (field === "userName") {
        var value = $("#" + field)
            .val()
            .trim();
        var rules = validationRules[field];
        if (rules.required && value !== "" && !rules.regex.test(value)) {
            $("#" + field).after(
                '<div class="error-message">' + rules.errorMessage + "</div>"
            );
        }
    }
    if (field === "userEmail") {
        var isEmail = value.includes("@");
        if (rules.required && value !== "") {
            if (
                isEmail &&
                !/^\s*[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test(
                    value
                )
            ) {
                $("#" + field).after(
                    '<div class="error-message">' +
                        rules.errorMessage +
                        "</div>"
                );
            } else if (
                !isEmail &&
                (!/^[0-9]+$/.test(value) || value.length !== 10)
            ) {
                $("#" + field).after(
                    '<div class="error-message">' +
                        rules.errorMessage +
                        "</div>"
                );
            }
        }
    }
});

// on otp click
$(".otp_btn").on("click", function() {
    var url =
        $(".otp_btn").attr("data-btnState") === "booking"
            ? `${route_path}/admin/store-booking`
            : `${route_path}/admin/otp-store`;
    var name = $("#userName")
        .val()
        .trim();
    var email_or_phone = $("#userEmail")
        .val()
        .trim();
    var hasErrors = false;
    Object.keys(validationRules).forEach(function(field) {
        var value = $("#" + field)
            .val()
            .trim();
        var rules = validationRules[field];
        $("#" + field)
            .next(".error-message")
            .remove(); // Remove existing error message
        if (rules.required && value === "") {
            $("#" + field).after(
                '<div class="error-message">' + rules.errorMessage + "</div>"
            ); // Append error message
            hasErrors = true;
        } else if (
            field === "userEmail" &&
            rules.regex &&
            value !== "" &&
            !rules.regex.test(value)
        ) {
            $("#" + field).after(
                '<div class="error-message">' + rules.errorMessage + "</div>"
            ); // Append error message
            hasErrors = true;
        }
    });
    //check for validation errors
    if (hasErrors) {
        return;
    } else {
        //shows otp buttons
        // $(".otp_btn").hide();
        $('#backBtn').css('display','none');
        $(".loader").css("display", "block");
        $("#fnl_msg").removeClass("animparent");
        $(".otp_dnon")
            .removeClass("otp_dnon")
            .hide()
            .fadeIn();
        setTimeout(function() {
            $(".loader").css("display", "none");
            var divElement = $('<div class="loader"></div>');
            $(".otp_btn")
                .addClass(".rsnsubmit")
                .text("Submit")
                .removeClass("otp_btn")
                .append(divElement)
                .show();
        }, 2000);
        reserveformAnim();
    }

    //resent otp counter and logics starts
    var countdownInterval, time;
    function resentNow() {
        time = 60;
        $(".resentCounter").toggleClass("d-none");
        function updateCounter() {
            let conditionalPrefix = (time < 10) ? '0' : '';
            $(".counterSeconds").html(conditionalPrefix + time);
            time--;

            if (time < 0) {
                clearInterval(countdownInterval);
                $(".resentCounter").toggleClass("d-none");
                $(".resentBtn").toggleClass("d-none");
            }
        }

        updateCounter();
        countdownInterval = setInterval(updateCounter, 1000);
    }

    function resentOtpEvent() {
        json.email_or_phone = $("#userEmail")
            .val()
            .trim();
        json.bookingID = $("#bookingID")
            .val()
            .trim();
        request = reqHandler(
            JSON.stringify(json),
            "post",
            `${route_path}/admin/otp-update`
        );
        request
            .then(function(response) {
                $(".otp_btn").attr("data-btnState", "booking");
            })
            .catch(function(err) {
                console.error(err.responseJSON);
            })
            .finally(() => {
                json.location = jsonData.location;
                sessionStorage.setItem("reserve", JSON.stringify(json));
            });
    }
    $(".resentBtn").on("click", function() {
        Object.keys(validationRules).forEach(function(field) {
            var value = $("#" + field)
                .val()
                .trim();
            var rules = validationRules[field];
            $("#" + field)
                .next(".error-message")
                .remove(); // Remove existing error message
            if (rules.required && value === "") {
                $("#" + field).after(
                    '<div class="error-message">' + rules.errorMessage + "</div>"
                ); // Append error message
                hasErrors = true;
            } else if (
                field === "userEmail" &&
                rules.regex &&
                value !== "" &&
                !rules.regex.test(value)
            ) {
                $("#" + field).after(
                    '<div class="error-message">' + rules.errorMessage + "</div>"
                ); // Append error message
                hasErrors = true;
            }
        });
        if (hasErrors) {
            return;
        } else {
            $(".resentBtn").toggleClass("d-none");
            resentNow();
            resentOtpEvent();
        }
    });
    //resent otp counter and logics ends

    let jsonString = sessionStorage.getItem("reserve");
    var jsonData = JSON.parse(jsonString);
    // Convert the modified object back to a JSON string
    jsonString = JSON.stringify(jsonData);
    var json = jsonString ? JSON.parse(jsonString) : {};
    json.name = $("#userName")
        .val()
        .trim();
    json.email_or_phone = $("#userEmail")
        .val()
        .trim();
    json.location = jsonData?.location.split("+")[1];

    var request;
    if (url === `${route_path}/admin/store-booking`) {
        $('#userName').prop('disabled',true);
        request = reqHandler(JSON.stringify(json), "post", url);
        request
            .then(function(response) {
                $(".otp_btn").attr("data-btnState", "booking");
                $("#bookingID").val(response.bookingID);
            })
            .catch(function(err) {
                console.error(err.responseJSON);
            })
            .finally(() => {
                json.location = jsonData.location;
                sessionStorage.setItem("reserve", JSON.stringify(json));
            });
    } else if (url === `${route_path}/admin/otp-store`) {
        var buttonsubmit=$('#getOtp').button();
        setLoader(buttonsubmit ,true,"Submitting");
        var parsedJson = JSON.parse(jsonString);
        var emailOrPhoneJson = { email_or_phone: parsedJson.email_or_phone };
        otp1 = $("#otp1").val();
        otp2 = $("#otp2").val();
        otp3 = $("#otp3").val();
        otp4 = $("#otp4").val();
        var otp = otp1 + otp2 + otp3 + otp4;
        combinedJson = {
            email_or_phone: emailOrPhoneJson.email_or_phone,
            otp: otp
        };
        // Hide error messages for elements with the class 'otp-required'
        $(".otp-required")
            .next(".error-message")
            .hide();
        let verification = jsonString;
        jsonString = JSON.stringify(combinedJson);
        request = reqHandler(jsonString, "post", url);
        request
            .then(function(response) {
                //thankmsg
                // $(".rsnsubmit").hide();
                $(".loader").css("display", "block");
                setTimeout(function() {
                    $(".loader").css("display", "none");
                    setLoader(buttonsubmit ,false,"Submitting","Submitted");
                    $("#first_frm").hide();
                    $(".tree_img")
                        .attr(
                            "src",
                            `${root_path}/images/others/reserved_tree.png`
                        )
                        .hide()
                        .fadeIn(1500);
                    $("#fnl_msg").removeClass("animparent");
                    var thankmsg =
                        "<div class='text-center anim_txt'><h4>Enjoy! your meal with us</h4><h3 class='primary_color'>Thank You</div>";
                    $("#fnl_msg")
                        .html(thankmsg)
                        .hide()
                        .fadeIn();
                    reserveformAnim();
                    setTimeout(() => {
                        location.reload()
                    }, 4000);
                    sessionStorage.removeItem("reserve");
                });

            })
            .catch(function(err) {
                setLoader(buttonsubmit ,false,"Submitting","Submit");
                console.error(err.responseJSON);
                $(".otp-required").after(
                    '<div class="error-message">' +
                        err.responseJSON.message +
                        "</div>"
                );
                $(".otp_inputs").val("");
            });
    }
});



//otp editable input field start

document.addEventListener("keydown", function (event) {
    if (event.key === "ArrowRight" || event.key === "ArrowLeft") {
        const currentIndex = Array.from(otpInputs).findIndex(input => input === document.activeElement);
        let nextIndex = currentIndex + (event.key === "ArrowRight" ? 1 : -1);

        while (nextIndex >= 0 && nextIndex < otpInputs.length) {
            if (otpInputs[nextIndex].value === "") {
                otpInputs[nextIndex].focus();
                break;
            }
            nextIndex += (event.key === "ArrowRight" ? 1 : -1);
        }
    }
});


//otp editable input field end


const otpInputs = document.querySelectorAll(".otp_inputs");

for (let i = 0; i < otpInputs.length; i++) {
    otpInputs[i].addEventListener('input', function(e) {
        // Allow only numeric input
        this.value = this.value.replace(/\D/g, '');

        // Move focus to the next input on keypress
        if (i < otpInputs.length - 1 && this.value !== '') {
            otpInputs[i + 1].focus();
        }
    });

    // Prevent non-numeric and special character keypress
    otpInputs[i].addEventListener('keypress', function(e) {
        const keyCode = e.keyCode || e.which;
        const isValidKey = /\d/.test(String.fromCharCode(keyCode));
        if (!isValidKey) {
            e.preventDefault();
        }
    });

    // Allow left and right arrow keys to switch between fields
    otpInputs[i].addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft' && i > 0) {
            otpInputs[i - 1].focus();
            // Move the cursor to the end of the previous input
            otpInputs[i - 1].setSelectionRange(1, 1);
        } else if (e.key === 'ArrowRight' && i < otpInputs.length - 1) {
            otpInputs[i + 1].focus();
            // Move the cursor to the end of the next input
            otpInputs[i + 1].setSelectionRange(0, 0);
        }

        // Handle backspace key
        if (e.key === 'Backspace') {
            if (i > 0 && this.value === '') {
                otpInputs[i - 1].focus();
                otpInputs[i - 1].value = '';
                // Move the cursor to the end of the previous input
                otpInputs[i - 1].setSelectionRange(1, 1);
            }
        }
    });
}
var combinedJson;
var otp1, otp2, otp3, otp4;

//global validation
function globalValidator(validRules, inputId) {
    const inputElement = $(`#${inputId}`);
    const errorElement = $(`#${inputId}Feedback`);
    let value = inputElement.val();
    if (value !== null && value !== undefined) {
        value = value.trim();
    }
    let isValid = true;

    if (validRules.required && !value) {
        errorElement.text("This field is required."); // inputElement.addClass("border-danger");
        isValid = false;
        return isValid;
    }

    if (validRules.regex && !validRules.regex.test(value)) {
        errorElement.text(validRules.errorMessage || "Invalid input."); // inputElement.addClass("border-danger");
        isValid = false;
        return isValid;
    } else {
        // inputElement.removeClass("border-danger");
        errorElement.text("");
    }

    if (validRules.length && value.length < validRules.length) {
        errorElement.text(
            `${validRules.name} must be ${validRules.length} characters long.`
        ); // inputElement.addClass("border-danger");
        isValid = false;
        return isValid;
    }
    return isValid;
}

function removeSpaces(inputElement) {
    // Remove leading and multiple spaces
    inputElement.value = inputElement.value.replace(/^\s+/, "").replace(/\s{2,}/g, " ");
}

function removeNumbers(inputElement) {
    // Remove numbers
    inputElement.value = inputElement.value.replace(/\d/g, "");
}
function sanitizeEmailInput(input) {
    // Replace characters that are not allowed
    input = input.replace(/^\s+/, "");
    input = input.replace(/\s{2,}/g, " ");
    input = input.replace(/[^A-Za-z\s]/g, " ");
    return input;
}

var validator_rules = {
    email: {
        id: "email",
        name: "Email",
        required: true,
        regex: /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/,
        errorMessage: "Please enter a valid email address."
    },

    password: {
        id: "password",
        name: "Password",
        required: true,
        errorMessage: "Password is required",
        length: 8
    },

    text: {
        id: "customername-field",
        name: "Input",
        required: "true",
        errorMessage: "Name is required",
        length: 3
    },

    textarea: {
        id: "comment",
        name: "Comment",
        required: true, // regex: /^\s+|\s{2,}|[^A-Za-z\s]|[\d]/g,
        errorMessage: "Comment is required",
        length: 5
    }
};

$(".validate-required").on("change blur", function(e) {
    let inputType = e.target.type;
    let inputId = e.target.id;
    globalValidator(validator_rules[inputType], inputId);
});

$(".validate-required").on("keyup", function(e) {
    let inputElement = $(`#${e.target.id}`);
    let errorElement = $(`#${e.target.id}Feedback`);
    // inputElement.removeClass("border-danger");
    errorElement.text("");
    if (e.target.type == "text") {
        $(this).val(sanitizeEmailInput($(this).val()));
    }
    if (e.target.type == "textarea") {
        var inputValue = $(this).val();
        inputValue = inputValue.replace(/^\s+/, "");
        inputValue = inputValue.replace(/\s{2,}/g, " ");
        $(this).val(inputValue);
    }
});
$("#backBtn").on("click", function() {
    $("#first_frm").show();
    $("#frm2").hide();
});

// $(".otp_inputs").on("keypress",function(event){
//     if(event.which < 48 || event.which >57){
//         event.preventDefault();
//     }
// });

// $(".otp_inputs").on("change",function(event){
//     $value = $(this).val();
//     if(isNaN($value)){
//         $(this).val('');
//     }
// });
function formatDate(dateString) {
    var dateParts = dateString.split("-");
    var day = dateParts[2];
    var month = dateParts[1];
    var year = dateParts[0];
    return day + "-" + month + "-" + year;
}

function convertTo24HourClock(time12Hour) {
    // Extract the hour, minute, and AM/PM parts
    const parts = time12Hour.split(' ');
    const time = parts[0];
    const period = parts[1];

    // Extract the hour and minute
    const [hour, minute] = time.split(':').map(Number);

    // Convert to 24-hour format
    let hour24 = hour;

    if (period === "PM" && hour < 12) {
        hour24 += 12;
    } else if (period === "AM" && hour === 12) {
        hour24 = 0;
    }

    // Format as 24-hour time
    const time24Hour = `${hour24.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
    return time24Hour;
}

function getCurrentTime24Hour() {
    var currentDate = new Date();
    var currentHour = currentDate.getHours();
    var currentMinute = currentDate.getMinutes();

    if (currentHour < 10) {
        currentHour = "0" + currentHour;
    }

    if (currentMinute < 10) {
        currentMinute = "0" + currentMinute;
    }

    var currentTime = currentHour + ":" + currentMinute;
    return currentTime;
}
function setLoader( btn,status,text,resetText){
    var elem='<div class="loader" style="margin-right: -22px;"></div>';
    btn.prop("disabled",status);
    btn.text(text);
    btn.append(elem);
    $(".loader").css("display", "block");
    if(resetText){
        btn.text(resetText);
        btn.append(elem);
        $(".loader").css("display", "none");
    }
    btn.toggleClass("loading",status)
  }


var lunchClicked = false,dinnerClicked = false,todayClicked = false,today;
let slots;

$(window).on("unload", function() {
    sessionStorage.clear();
});
$("#seat_time").on("click", function () {
    var locationVal = $("#location").val();
    var dateVal = $("#seatDate").val();
    var lunchClick = $("#lunchBtn").hasClass("active");
    var dinnerClick = $("#dinnerBtn").hasClass("active");

    if (locationVal!=""&& dateVal !="" &&!lunchClick && !dinnerClick ) {
        console.log("not worked");
        $(".time-error").css("opacity", "1").text("Please select Lunch or Dinner");
    }

});
