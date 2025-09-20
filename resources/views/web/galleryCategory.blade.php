@extends('layouts.web.web')
@section('main_content')
<!-- start gallery  -->
<section class="sec_pd" style="min-height: 50vh">
  <div class="container">
    <!-- heading -->
    <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto m-auto mb-md-5 mb-3">
      <div class="text-center">
        <div class="">
          <h1 class="primary_color filter_gallery_title title_dk_view">Party & celebration with us</h1>
          <h1 class="primary_color filter_gallery_title title_mb_view">Party <br>& <br>celebration with us </h1>
        </div>
      </div>
    </div>
    <!-- heading -->
    <div class="row mb-md-5 mb-4">
      <div class="controls text-center" id="gallery_category">
        <input type="hidden" id="gallery_type_id" value="{{$type}}">
      </div>
    </div>
    <div id="filter_container" class="product_data tz-gallery">
      <div class="row g-md-5 g-3 mt-md-3 mt-3" id="set_filter_data">

      </div>
      <!-- <button class="btn btn-default mt-5 common_btn common_btn_center load_more" hidden id="load_more">Load more</button> -->
    </div>
  </div>
</section>
<!-- start footer-->
@endsection
@push('web_scripts')
<script type="text/javascript" src="{{ asset('web_assets/js/others/gallery-category.js')}}"></script>
<script type="text/javascript" src="{{ asset('web_assets/js/others/jquery.fancybox.min.js')}}"></script>
@endpush
@push('web_style')
<style>
  @import url("{{ asset('web_assets/css/others/jquery.fancybox.min.css')}}");
  @import url("{{ asset('web_assets/css/others/gallery_category.css') }}");
</style>
@endpush
