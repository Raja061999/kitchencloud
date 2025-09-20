@extends('layouts.admin.app')

@section('title', \App\CentralLogics\translate('add new gallery'))

@push('css_or_js')
<style>
    .file_upload{
        width: 150px!important;
        height: 150px!important;
    }
</style>
@endpush

@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
            <img width="20" src="{{asset('assets/admin/img/icons/brand-setup.png')}}" alt="">
            {{ \App\CentralLogics\translate('Gallery Setup') }}
        </h2>
    </div>
    @if(in_array('create_events_page_access',$userPermissions))
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{route('admin.gallery.save')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label class="input-label required" for="category">Category</label>
                        <select name="category" class="form-control" id="category" required>
                            <option value="">{{ \App\CentralLogics\translate('Select Category') }}</option>
                            @foreach(\App\Model\gallery::where(['status'=>1])->get() as $category)
                                <option value="{{$category['id']}}">{{$category['category']}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group lang_form" id="caption_data">
                            <label class="input-label required">
                            {{ \App\CentralLogics\translate('Caption') }}
                            </label>
                            <input type="text" name="captions" class="form-control" maxlength="255" placeholder="Caption" id="captionInput" value="{{ old('captions') }}" required>
                            <p id="error"></p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="">
                            <div class="mb-2">
                                <label class="text-capitalize">{{ \App\CentralLogics\translate('category_Image') }}</label>
                                <small class="text-danger"> * ( {{ \App\CentralLogics\translate('ratio') }} 4:3 )</small>
                            </div>
                            <div class="row" id="coba"></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4">
                    <button type="reset" id="resetButton" class="btn btn-secondary">{{\App\CentralLogics\translate('reset')}}</button>
                    <button type="submit" id="gallery-submit" class="btn btn-primary">{{\App\CentralLogics\translate('submit')}}</button>
                </div>

            </form>
        </div>
    </div>
    @endif

        @if(in_array('gallery_view_page_access',$userPermissions))
        <div class="card">
            <div class="px-20 py-3">
                <div class="row gy-2 align-items-center">
                    <div class="col-lg-8 col-sm-4 col-md-6">
                    <h5 class="text-capitalize d-flex align-items-center gap-2 mb-0">
                        {{\App\CentralLogics\translate('Gallery List')}}
                        <span class="badge badge-soft-dark rounded-50 fz-12">{{ $galleries->total() }}</span>
                    </h5>
                </div>
                <div class="col-lg-4 col-sm-8 col-md-6">
                    <form action="{{url()->current()}}" method="GET">
                        <div class="input-group">
                            <input id="data_Search_" type="search" name="search" class="form-control"
                                placeholder="{{translate('Search by Category')}}" aria-label="Search" value="{{$search}}" required autocomplete="off">
                                <a href="{{ url()->current() }}"><button type="button"
                                            class="btn search-refresh"><i class="tio-refresh" title="Refresh"></i>
                                        </button></a>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('search')}} </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="table-responsive datatable-custom">
            <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                <thead class="thead-light">
                    <tr>
                        <th>{{\App\CentralLogics\translate('SL')}}</th>
                        <th>{{ \App\CentralLogics\translate('Image') }}</th>
                        <th>{{ \App\CentralLogics\translate('Caption') }}</th>
                        <th>{{ \App\CentralLogics\translate('Category') }}</th>
                        <th class="text-center">{{\App\CentralLogics\translate('action')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($galleries as $key=> $gallery)
                    <tr>
                        <td>{{$key+1 }}</td>
                        <td>
                            <div class="avatar-lg rounded border" style="overflow:hidden;">
                            @if(!empty($gallery['images']))
                            @foreach(json_decode($gallery['images'], true) as $key => $image)
                                <img class="img-fit rounded"
                                    src="{{ $image_path . $image['filename'] }}"
                                    onerror="this.src='{{ asset('assets/admin/img/160x160/img2.jpg') }}'"
                                    alt="">
                            @endforeach
                            @endif
                            </div>
                        </td>
                        <td>{{$gallery->caption}}</td>
                        <td>{{collect(\App\Model\gallery::where(['id'=>$gallery->category_id])->pluck('category'))->join('')}}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a class="btn btn-outline-info square-btn"
                                    href="{{route('admin.gallery.edit-gallery',[$gallery['id']])}}"><i class="tio tio-edit"
                                     data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('edit')}}"></i></a>
                                <a class="btn btn-outline-danger square-btn" href="javascript:"
                                    onclick="form_alert('gallery-{{$gallery['id']}}','{{\App\CentralLogics\translate('Want to delete this ?')}}')"><i class="tio tio-delete"
                                     data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('delete')}}"></i></a>
                            </div>
                            <form action="{{route('admin.gallery.delete-gallery',[$gallery['id']])}}"
                                method="post" id="gallery-{{$gallery['id']}}">
                                @csrf @method('delete')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->

        <div class="table-responsive mt-4 px-3">
            <div class="d-flex justify-content-end">
                {!! $galleries->links() !!}
            </div>
        </div>
        @if(count($galleries)==0)
            <div class="text-center p-4">
                <img class="mb-3" src="{{asset('assets/admin')}}/svg/illustrations/sorry.svg" alt="Image Description" style="width: 7rem;">
                <p class="mb-0">{{ translate('No data to show') }}</p>
            </div>
        @endif

    </div>
</div>
@endif

@endsection

@push('script_2')
    <script src="{{asset('assets/admin/js/spartan-multi-image-picker.js')}}"></script>

    <script>

        $("form").on("submit", function() {
            $("#gallery-submit").prop("disabled", true);
        });

        $('#resetButton').click(function () {
            $.each($('#coba').children(), function(key, child) {
                if(!$(child).hasClass('reader')){
                    $(child).remove();
                }
            });
        });
            $(document).ready(function() {
                $('#captionInput').on('keyup', function() {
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

    </script>
    <script type="text/javascript">
$(document).ready(function(){
   var href = window.location.href,
       newUrl = href.substring(0, href.indexOf('?'))
   window.history.replaceState({}, '', newUrl);
});
</script>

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

        $(document).ready(function(){
            $(".spartan_item_wrapper img").attr("title","Choose File")
        })

    </script>
@endpush
