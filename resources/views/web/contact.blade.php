@extends('layouts.web.web')
@section('main_content')
<!-- <meta name="csrf-token" content="{{ csrf_token() }}"> -->

<div class="main">
    <!-- drop us aline -->
    <section class="pos_drop pt-4 pb-4 p-xl-0">
      <div class="container text-lg-start text-center">
        <div class="row">
          <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12 col-sm-12 align-self-center">
            <div>
              <h1 class="animatable fadeInUp">Drop Us a Line</h1>
              <p class="animatable fadeInUp animated_delay">Feedbacks, special request & enquiries. We’re here for it all.</p>
            </div>
          </div>
          <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12 col-sm-12 mt-md-0 mt-4">
            <div class="card contact_card bg_con_brown">
              <form  id="contactUsForm" >
              @csrf
                <div class="input_name cus-form-group mb-5">
                    <input
                    type="text"
                    class="form-control cus_form_control cus_input bdr_less_input p-0 validate-required"
                    id="name"
                    placeholder=" "
                    name="name"
                    autocomplete="off"
                    maxlength="21"
                    {{-- oninput="this.value = this.value.replace(/[^a-zA-Z.]/g, '').replace(/(\.+)(?=.)/g, '$1');" --}}
                >

                  <label for="name" class="bdr_less_input_label " style="color:#ff9d00;">Full name
                  </label>
                  <div id="nameFeedback" class="error-message"></div>
                </div>
                <div class="input_name cus-form-group mb-5">
                  <input type="email" class="form-control cus_form_control cus_input bdr_less_input p-0 validate-required "  maxlength="50" id="email" placeholder="" name="email" autocomplete="off" oninput="this.value=this.value.replace(/[^A-Za-z0-9\s@._-]+/, '');">
                  <label for="email" class="bdr_less_input_label" style="color:#ff9d00;">Email Address
                  </label>
                  <div id="emailFeedback" class="error-message"></div>
                </div>
                <div class="cus-form-group mb-5">
                  <textarea maxlength="250" type="textarea" class="form-control cus_textarea_black cus_textarea bdr_less_textarea text-white p-0 validate-required" rows="5" id="comment" name="comment"></textarea>
                  <label for="comment" class="bdr_less_textarea_label" style="color:#ff9d00;">Write your message</label>
                  <div class="row">
                  <div id="commentFeedback" class="error-message col-10"></div>
                 <div id="the-count" class="col-2 " style="margin-top: 10px;">
                        <span id="current" style="color:#ff9d00;" class="mt-3">0</span>
                        <span id="maximum" style="color:#ff9d00;" class="mt-3">/ 250</span>
                </div>
                  </div>
                </div>
                <button type="submit" id="click" class="btn common_btn con_submit_btn common_btn_center mt-5" >Submit</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- start leaf section -->
    <section style="overflow: hidden;">
      <div class="" >
          <div class="row">
              <div id="separation_leaf">
              </div>
          </div>
      </div>
    </section>
    <!-- lets find us -->
    <section class="sec_pd">
      <div class="container text-lg-start text-center" >
          <div class="row">
            <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12 col-sm-12 align-self-center">
              <div class="lets">
                <h1 class="animatable fadeInUp">Let’s Find Us</h1>
                <p class="animatable fadeInUp animated_delay"> Why not visit our heaven? We are just one click away!!!</p>
              </div>
              <div class="con_location mt-md-5 mt-3 animatable fadeInUp animated_delay1">
                <img src="{{asset('web_assets/images/logo/location.png')}}" loading="lazy" alt="" class="mq_soc_icon"/>
                <address class="address mt-3">
                  <p>The Palm Jumeirah -<br>Dubai - UAE</p>
                </address>
                <div class="mt-md-5 mt-3">
                  <a  href="https://www.google.com/maps/search/?api=1&query={{ $branchess[0]->latitude }},{{ $branchess[0]->longitude }}" target="_blank" class="primary_color open_map">Open in Google Map <span><img src="{{asset('web_assets/images/logo/arrow_right.png')}}"/></span></a>

                </div>
              </div>
            </div>
            <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12 col-sm-12 mt-lg-0 mt-4">
              <div class="mapsec">
                <div style="width: 100%"><iframe width="100%" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=The%20Palm%20Jumeirah,%20Dubai,%20UAE+(Lets%20Dine)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"><a href="https://www.maps.ie/distance-area-calculator.html">measure distance on map</a></iframe></div>
              </div>
            </div>
          </div>
      </div>
    </section>
    <!-- Tag us on Social media -->
    <section class="sec_pd bg_letskeep con_sec_pd pos_relative mq_dic_space" style=" padding: 7rem 0 10rem 0; background: linear-gradient(1.03deg, #271C0D 0.64%, rgba(39, 28, 13, 0) 98.88%);">
      <!-- contact -->
      <div class="container-fluid p-0 text-lg-start text-center">
        <div class="row g-0" id="">
          <div class=" col-xxl-9  col-xl-9 col-lg-12 col-md-12 col-sm-12 ms-auto align-self-center bg_brown" style=" position: relative;">
            <div class="con_dflex">
              <div class="" style="">
                <div class="con_character">
                    <img src="{{asset('web_assets/images/main/dinechar.webp')}}" class="img-fluid mq_dinechar-wd" loding="lazy" style="margin: 0 auto;display: table;">
                      <!-- bolls top moving animation -->
                      <ul class="circles">
                        <li>
                            <img src="{{asset('web_assets/images/home/contact/instagram.png')}}"/>
                        </li>
                        <li>
                            <img src="{{asset('web_assets/images/home/contact/facebook.png')}}"/>
                        </li>
                        <li>
                            <img src="{{asset('web_assets/images/home/contact/whatsapp.png')}}"/>
                        </li>
                        <li>
                            <img src="{{asset('web_assets/images/home/contact/youtube.png')}}"/>
                        </li>
                        <li>
                            <img src="{{asset('web_assets/images/home/contact/instagram.png')}}"/>
                        </li>
                        <li>
                            <img src="{{asset('web_assets/images/home/contact/facebook.png')}}"/>
                        </li>
                        <li>
                            <img src="{{asset('web_assets/images/home/contact/whatsapp.png')}}"/>
                        </li>
                        <li>
                            <img src="{{asset('web_assets/images/home/contact/youtube.png')}}"/>
                        </li>
                    </ul>
                    <!-- bolls top moving animation -->
                </div>
              </div>
              <div class="contact animatable fadeInUp">
                  <div class="con_sec ">
                    <h2 class="primary_color">Tag us on Social media</h2>
                    <p class="main_head_sub_para">We value your input and look forward to serving you better.</p>
                  </div>
                    <ul class="smedia_icons">
                      @foreach ($data as $media)
                      <a href="{{ $media->link }}" style="display:inline-block">
                      <li>
                        <div class="social_details_item">
                          <img src="{{asset('web_assets/images/logo/'.$media->name.'.png')}}" loading="lazy" alt="" class="ft_soc me-2">
                          <div>{{ $media->name }}</div>
                        </div>
                      </li>
                    </a>


                      @endforeach
                      {{-- <li>
                        <div class="social_details_item">
                          <img src="{{asset('web_assets/images/logo/whatsapp.png')}}" loading="lazy" alt="" class="ft_soc me-2">
                          <div>WhatsApp</div>
                        </div>
                      </li>
                      <li>
                        <div class="social_details_item">
                          <img src="{{asset('web_assets/images/logo/instagram.png')}}" loading="lazy" alt="" class="ft_soc me-2">
                          <div>Instagram</div>
                        </div>
                      </li>
                      <li>
                        <div class="social_details_item">
                          <img src="{{asset('web_assets/images/logo/youtube.png')}}" loading="lazy" alt="" class="ft_soc me-2">
                          <div>Youtube</div>
                        </div>
                      </li> --}}

                  </ul>
                </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  <script>
    $(function() {
        var isNameValidate;
        var isEmailValidate;
        var isCommentValidate;

      $("#name").on ("keyup", function(event){
        var name = event.target.value;
        var nameErrorMessage ="";
        isNameValidate = true;
        if(name === ""){
          nameErrorMessage ="Please enter your name.";
          isNameValidate = false;
        }else{
            var regex = /^\S.*\S$/;
            if (regex.test(name)) {
             }else{
                   nameErrorMessage ="Please enter a valid name.";
                   isNameValidate = false;
            }
        }
        $("#name-error").text(nameErrorMessage);
      })

      $("#email").on("keyup", function (event) {
    var email = event.target.value;
    var emailErrorMessage = "";
    isEmailValidate = true;
    if (email === "") {
        emailErrorMessage = "Please enter an email address.";
        isEmailValidate = false;
    } else if (!/^[a-zA-Z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/
.test(email)) {
        emailErrorMessage = "Please enter a valid email address.";
        isEmailValidate = false;
    }
    $("#email-error").text(emailErrorMessage);
});


      $("#comment").on("keyup", function (event) {
          var comment = event.target.value;
          var commentErrorMessage = "";
          isCommentValidate=true;
          if (comment === "") {
              commentErrorMessage = "Please enter a comment.";
              isCommentValidate=false;
          }
           $("#comment-error").text(commentErrorMessage);

          var characterCount = $(this).val().length,
      current = $('#current'),
      maximum = $('#maximum'),
     theCount = $('#the-count');

  current.text(characterCount);
    if (characterCount >= 250) {
    maximum.css('color', '#dc0002');
    current.css('color', '#dc0002');
    theCount.css('font-weight','bold');
  }else{
    maximum.css('color', '#ff9d00');
    current.css('color', '#ff9d00');
    theCount.css('font-weight','normal');
  }

      });

      $('#contactUsForm').submit(function(event){
        event.preventDefault();
        const button = $(this).find('button')
        const data = $(this).serialize();
        const decodedData = new URLSearchParams(data);
        // fetch value from dom
        decodedData.append('type' , 'contact');
        const stringData = decodedData.toString();
        // if(isNameValidate && isEmailValidate && isCommentValidate ){
                setLoader(button ,true,"Submitting")
          $.ajax({
              type: 'POST',
              url: '{{route('admin.feedback')}}',
              data: stringData,
              success: function (response) {
                console.log('AJAX request successful:', response);
                if(response){
                  $('#click').prop('disabled', true);
                  $('#click').text("Submitted");
                  $('#contactUsForm')[0].reset();

                  current = $('#current').css('color', '#ff9d00');
                  maximum = $('#maximum').css('color', '#ff9d00');
                  theCount = $('#the-count').css('font-weight','normal');
                  current.text(0);

                  setLoader(button ,false,"Submitted","Submit")

                }
              },
             error: function (err) {
                        console.log(err.responseJSON.errors)
                           var errors = err.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        $('#' + key + 'Feedback').html(value[0]);
                    });
                    setLoader(button ,false,"Failed" ,"Submit")
                    }
            });
        // }
      });
      function setLoader( btn,status,text,resetText){
        btn.prop("disabled",status);
        btn.text(text);
        setTimeout(() => {
        btn.text(resetText);
        }, 2000);
        btn.toggleClass("loading",status)
      }
      $('#click').on('click' ,(event) =>  triggerInput(event.target))
        function triggerInput(ele) {
          var form = $(ele).closest('form');
          var inputs = form.find('input:not(:hidden), textarea:not(:hidden)');
          inputs.each(function () {
              var element = $(this);
              console.log(element)
              $(element).trigger('keyup')
            });
          }
      });

      var isNameValid = true;
var isEmailValid = true;
var isCommentValid = true;



      //validation for the form element
      function globalValidator(validRules, inputId) {
    const inputElement = $(`#${inputId}`);
    const errorElement = $(`#${inputId}-error`);
    let value = inputElement.val();
    if (value !== null && value !== undefined) {
        value = value.trim();
    }
    let isValid = true;

    if (validRules.required && !value) {
        errorElement.text("This field is required.");
        // inputElement.addClass("border-danger");
        isValid = false;
        return isValid;
    }

    if (validRules.regex && !validRules.regex.test(value)) {
        errorElement.text(validRules.errorMessage || "Invalid input.");
        // inputElement.addClass("border-danger");
        isValid = false;
        return isValid;
    } else {
        // inputElement.removeClass("border-danger");
        errorElement.text("");
    }
    if (validRules.length && value.length < validRules.length) {
        errorElement.text(`${validRules.name} must be ${validRules.length} characters long.`
        );
        // inputElement.addClass("border-danger");
        isValid = false;
        return isValid;
    }

    return isValid;
}
function sanitizeEmailInput(input) {
    // Replace characters that are not allowed
    // console.log(input);
    input = input.replace(/^\s+/, '');
    input = input.replace(/\s{2,}/g, ' ');
    input = input.replace(/[^A-Za-z\s]/g, ' ');
    return input;
}

var validator_rules = {
    email: {
        id: "email",
        name: "email",
        required: true,
        regex: /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/,
        errorMessage: "Please enter a valid email address.",
    },
    text: {
        id: "customername-field",
        name: "name",
        required: "true",
        errorMessage: "Name is required",
    },
    textarea: {
        id: "comment",
        name: "message",
        required: true,
        // regex: /^\s+|\s{2,}|[^A-Za-z\s]|[\d]/g,
        errorMessage: "Comment is required",
    },
};

$(".validate-required").on('change blur', function (e) {
    console.log("test = ", e.target.type);
    let inputType = e.target.type;
    let inputId = e.target.id;

    globalValidator(validator_rules[inputType], inputId)
});
$('.validate-required').on('keyup', function (e) {
    let inputElement = $(`#${e.target.id}`);
    let errorElement = $(`#${e.target.id}-error`);
    // inputElement.removeClass("border-danger");
    errorElement.text("");
    if (e.target.type == "text") {
        console.log(e.target.type);
        $(this).val(sanitizeEmailInput($(this).val()));
    }
    if (e.target.type == "textarea") {
        console.log(e.target.type);
            var inputValue = $(this).val();
            inputValue = inputValue.replace(/^\s+/, '');
            inputValue = inputValue.replace(/\s{2,}/g, ' ');
            $(this).val(inputValue);
    }



});

  </script>
@endsection

@push('web_styles')
<link rel="stylesheet" href="{{ asset('web_assets/css/others/contact_us.css') }}">


<style>
    .bg_contact{
        background-image: linear-gradient(360deg, #0000007d 0%,#00000052 100%),url('{{ asset('web_assets/images/contact_us/others/bg_contact.webp') }}');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: top center;
        height: 100vh;
    }
    #the-count {
                float: right;
             padding: 0.1rem 0 0 0;
               font-size: 0.875rem;
}

</style>
@endpush
