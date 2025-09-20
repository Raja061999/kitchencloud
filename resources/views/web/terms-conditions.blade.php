@extends('layouts.web.web')
@section('main_content')
<style>
@import url('asset/css/main/bootstrap.min.css');
@import url('asset/css/main/animate.min.css');
@import url('asset/css/main/fonts.css');
@import url('asset/css/main/main.css');

#contents{
    padding: var(--padding);
}
.container{
  padding: 0 30px 20px;
  color: #FFFFFF;
}
.privacy_policy{
    padding: 15px 0;
    color: var(--primary-color);
    text-align: center;
}
.cookies{
    color: var(--primary-color);
    cursor: pointer;
}
.second_header{
    color: var(--primary-color);
    margin-top: 25px;
}
.bg_nav {
    position: inherit!important;
    top: 20px;
    left: 0;
    right: 0;
    z-index: 99;
    padding: 0;
}


</style>
 <section id="contents" class="show_cont">
        <div class="container">
            <div class="row">
                <h2 class="mobile_back privacy_policy" ><span class="back_to_page"></span>Terms & Conditions</h2>
            </div>
        </div>
    </section>
@endsection
