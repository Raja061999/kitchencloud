@extends('layouts.admin.app')

@section('title', \App\CentralLogics\translate('update_gallery'))

@push('css_or_js')
<style>
    .file_upload{
        width: 150px!important;
        height: 150px!important;
    }
    .col-3{
        max-width: 100%!important;
    }
</style>
@endpush

@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
            <img width="20" src="{{asset('assets/admin/img/icons/brand-setup.png')}}" alt="">
            Update Gallery
        </h2>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <form action="{{route('admin.gallery.update-gallery',[$galleries['id']])}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <label for="category" class="required">Category </label>
                                <select name="category" id="category" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach(\App\Model\gallery::where(['status'=>1])->get() as $category)
                                        <option value="{{$category['id']}}" {{ $category['id'] == $galleries['category_id'] ? 'selected' : ''}}>{{$category['category']}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group lang_form" id="caption_data">
                                    <label class="input-label required">
                                        Caption
                                    </label>
                                    <input type="text" name="captions" class="form-control"  id="captionInput" maxlength="255" placeholder="Caption" value="{{$galleries['caption']}}" required>
                                     <p id="error"></p>
                                </div>
                            </div>

                            <div class="form-group col-12">
                                <label>{{ \App\CentralLogics\translate('category_Image') }}</label><small
                                    style="color: red"> * ( {{ \App\CentralLogics\translate('ratio') }} 4:3 )</small>
                                <div class="col-12">
                                    <div class="row col-12 mb-3">
                                        @if(!empty($galleries['images']))
                                        @foreach (json_decode($galleries['images'],true) as  $key => $value)
                                            <div class="col-3 mt-3">
                                                <img style="height: 200px;width: 100%"
                                                    src="{{$image_path . $value['filename']}}">
                                                <a data-href="{{route('admin.gallery.remove-image',[$galleries['id'],str_replace('gallery/', '', $value['filename'])])}}"
                                                onclick="confirmDelete(this)"
                                                style="margin-top: -35px;border-radius: 0"
                                                class="btn btn-danger btn-block btn-sm">{{translate('Remove')}}</a>
                                            </div>
                                        @endforeach
                                        @endif
                                    </div>
                                </div>
                                    <div class="row" id="coba"></div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-3">
                            <button type="reset" id="resetButton" class="btn btn-secondary">{{\App\CentralLogics\translate('reset')}}</button>
                            <button type="submit"  id="gallery-submit" class="btn btn-primary">{{\App\CentralLogics\translate('update')}}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script_2')
    <script src="{{asset('assets/admin/js/spartan-multi-image-picker.js')}}"></script>

    <script type="text/javascript">
        $(function () {
            $("#coba").spartanMultiImagePicker({
                fieldName: 'gallery_image[]',
                rowHeight: '215px',
                groupClassName: 'col-3',
                maxFileSize: '',
                placeholderImage: {
                    image: '{{asset('assets/admin/img/400x400/img2.jpg')}}',
                    width: '100%'
                },
                dropFileLabel: "Drop Here",
                onAddRow: function (index, file) {

                },
                onRenderedPreview: function (index) {

                },
                onRemoveRow: function (index) {

                },
                onExtensionErr: function (index, file) {
                    toastr.error('{{ translate("Please only input png, jpg, or jpeg type file") }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                },
                onSizeErr: function (index, file) {
                    toastr.error('{{ translate("overall_image_size") }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                }
            });
        });


        $('#resetButton').click(function () {
            $.each($('#coba').children(), function(key, child) {
                if(!$(child).hasClass('reader')){
                    $(child).remove();
                }
            });
        });

        $("form").on("submit", function() {
            $("#gallery-submit").prop("disabled", true);
        });

            $(document).ready(function() {

                $('#captionInput').on('input', function() {
                    var inputValue = $(this).val();
                    var regex=/^[A-Za-z]+([ ]?[A-Za-z0-9]+[!@#$%^&*()_+|~=`{}\[\]:";'<>?,./\\-]*)*$/;
                    var inputCount=$(this).val().length
                     $("#error").css('color','red')
                    if(inputCount=="0"){
                        $("#error").html("please enter a caption")
                        $("#gallery-submit").prop("disabled", true);
                        console.log(inputCount)
                    }else{
                         if(!regex.test(inputValue)){
                        $("#error").html("please enter valid caption")
                        $("#gallery-submit").prop("disabled", true);
                     }else{
                       $("#error").html("")
                       $("#gallery-submit").prop("disabled", false);
                     };

                    }
                });
            });

            function confirmDelete(ele) {
                Swal.fire({
                    title: `{{\App\CentralLogics\translate('are_you_sure')}}`,
                    text: `{{\App\CentralLogics\translate('you want to remove this image?')}}`,
                    type: 'warning',
                    showCancelButton: true,
                    cancelButtonColor: 'default',
                    confirmButtonColor: '#FC6A57',
                    cancelButtonText: 'No',
                    confirmButtonText: 'Yes',
                    reverseButtons: true
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            method   : 'get',
                            url      : ele.getAttribute('data-href'),
                            success  : function (response) {
                                setLoader(ele,true)
                                $('#loader').hide();
                                $(ele).closest('.col-3').remove();
                                if(response){
                                    toastr.success(response.res, {
                                        CloseButton: true,
                                        ProgressBar: true
                                    });
                                }
                            },
                            error   : function (error) {
                                $('#loader').hide();
                                let err=error.responseJSON.errors;
                                if (Array.isArray(err)) {
                                    err = err.join(', ');
                                }

                                toastr.error(err, {
                                    closeButton: true,
                                    progressBar: true
                                });
                            }
                        });
                    }
                });
}

        function setLoader(ele, status, text, resetText = '') {
            btn = $(ele);
            var previousEle = $(ele).prev();
            var nextEle = $(ele).next();
            btn.toggleClass('disabled');
            btn.toggleClass("loading", status)
        }
        $(document).ready(function(){
            $(".spartan_item_wrapper img").attr("title","Choose File")
        })
    </script>
@endpush
