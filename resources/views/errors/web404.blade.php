<!DOCTYPE html>
<html lang="en">

<head>
    <title>Lets Dine</title>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover, user-scalable=no, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{csrf_token()}}">
    <link rel="shortcut icon" href="{{ asset('web_assets/logo/favicon.png') }}">


<style>

@import url('{{ asset('web_assets/css/main/bootstrap.min.css') }}');
@import url('{{ asset('web_assets/css/main/fonts.css') }}');
@import url('{{ asset('web_assets/css/main/main.css') }}');


body {
  display: flex;
  min-height: 100vh;
 }

.v_center {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  justify-content: center;
}

.error-page {
  margin: auto;
}
.error-page__heading-title {
  text-transform: capitalize;
  font-size: 36px;
  font-weight: 500;
  color: var(--color-white);
}
.error-page__heading-desciption {
  margin-top: 10px;
  color: var(--color-white);
  font-size: 4rem;
  font-weight: 200;
}

.eyes {
  display: flex;
  justify-content: center;
  gap: 2px;
  position: absolute;
  left: 62px;
  top: 33px;
}

.eye {
  width: 50px;
  height: 50px;
  background-color: var(--primary-color);
  border-radius: 50%;
  display: grid;
  place-items: center;
}
.eye__pupil {
  width: 10px;
  height:10px;
  background-color: var(--color-black);
  border-radius: 50%;
  animation: movePupil 2s infinite ease-in-out;
  transform-origin: center center;
  /*
  To reverse the animation of the right eye, uncomment this.
  */
}
@keyframes movePupil {
  0%, 100% {
    transform: translate(0, 0);
  }
  25% {
    transform: translate(-10px, -10px);
  }
  50% {
    transform: translate(10px, 10px);
  }
  75% {
    transform: translate(-10px, 10px);
  }
}

.home-btn{
  color: var(--primary-color);
  background-color: #000;
}

.home-btn:hover{
  background-color: var(--primary-color);
  color: var(--color-white) !important;
}

.error-section{
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 20px;
}

.not_pict{
  max-width: 300px;
  position: relative;
}

@media only screen and (max-width: 768px) {

   .error-page__heading-title {
   font-size: 30px;
 }

 .error-page__heading-desciption {
  font-size: 3rem;
}
}

.bot-image{
    display: flex;
    margin-left: 76px;
 }

 @media only screen and (max-width: 425px) {

.eyes {
  left: 68px;
  top: 41px;
}

.eye {
  width: 40px;
  height: 40px;
}

.bot-image{
    display: flex;
    margin-left: 51px;
 }

 }



 @media only screen and (max-width: 320px) {
    .eyes {
      left: 54px;
    top: 31px;
   }

.eye {
  width: 35px;
  height: 35px;
}

.error-page__heading-title {
    font-size: 25px;
}
 }



 /* //404// */

 .line {
  fill: none;
  stroke: var(--primary-color);
  stroke-width: 12;
  stroke-dasharray: 200 100;
}

.anim {
  -webkit-animation: swirls 2s linear infinite;
  -moz-animation: swirls 2s linear infinite;
  -o-animation: swirls 2s linear infinite;
  animation: swirls 2s linear infinite;
}

@keyframes swirls {
  from {
    stroke-dashoffset: 0;
  }
  to {
    stroke-dashoffset: 300;
  }
}

.four_icon{
  width: 200px;
  justify-content: center;
  padding-bottom: 10px;
}
</style>
</head>
<body class="cus_scroll smooth-scroll @if(request()->is('web/story') || request()->is('web/gallery-category') || request()->is('web/gallery') || request()->is('web/promotion') ) bg_body @endif">
 <div class="main error-page ">
     <div class="container">
      <div class="v_center">
      <div class="error-section">
        <div class="four_icon">
          <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
            x="0px" y="0px" viewBox="0 0 786.94 294.29" style="enable-background:new 0 0 786.94 294.29;"
            xml:space="preserve">
            <path class="line anim" d="M151.13,226.53H26.2v-56.4L151.13,21.64h59.77v151.69h30.98v53.2h-30.98v46.13h-59.77V226.53z M151.13,173.33V95.65
                   l-66.01,77.67H151.13z" />
            <path class="line anim" d="M669.99,226.53H545.07v-56.4L669.99,21.64h59.77v151.69h30.98v53.2h-30.98v46.13h-59.77V226.53z M669.99,173.33V95.65
                   l-66.01,77.67H669.99z" />
            <path class="line anim" d="M393.47,80.81c36.58,0,66.34,29.76,66.34,66.34c0,36.58-29.76,66.34-66.34,66.34s-66.34-29.76-66.34-66.34
                   C327.13,110.57,356.89,80.81,393.47,80.81 M393.47,21.81c-69.22,0-125.34,56.11-125.34,125.34s56.11,125.34,125.34,125.34
                   s125.34-56.11,125.34-125.34S462.69,21.81,393.47,21.81L393.47,21.81z" />
          </svg>
        </div>
        <div>
          <h1 class="error-page__heading-title">Looks like you're lost</h1>
        </div>
        <div class="bot-image">
          <div class="not_pict">
        <img src="{{ asset('web_assets/asset/images/main/dinechar.webp') }}" class="notfound_image w-100" alt="cloud_warmcasino.png">

            <div class="eyes">
              <div class="eye">
                <div class="eye__pupil eye__pupil--left"></div>
              </div>
              <div class="eye">
                <div class="eye__pupil eye__pupil--right"></div>
              </div>
            </div>
          </div>
        </div>
        <div>
          <a href="{{ url('/') }}" class="home-btn btn btn-default mt-4 common_btn common_btn_center">Back to Home</a>
        </div>
      </div>
    </div>
    </div>
 </div>
</body>
</html>

