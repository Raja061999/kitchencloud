@extends('layouts.admin.app')

@section('title', \App\CentralLogics\translate('Add new category'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/brand-setup.png')}}" alt="">
                {{\App\CentralLogics\translate('category_Setup')}}
            </h2>
        </div>

        @php($language = \App\Model\BusinessSetting::where('key', 'language')->first())
        @php($language = $language->value ?? null)
        @php($default_lang = 'en')
        @if(in_array('add_new_category_access',$userPermissions))
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{route('admin.category.store')}}" id="categoryForm" method="post" enctype="multipart/form-data">
                    @csrf
                    @if ($language)
                    @php($default_lang = json_decode($language)[0])
                    <ul class="nav nav-tabs mb-4 max-content">
                        @foreach (json_decode($language) as $lang)
                            <li class="nav-item">
                                <a class="nav-link lang_link {{ $lang == $default_lang ? 'active' : '' }}" href="#"
                                    id="{{ $lang }}-link">{{ \App\CentralLogics\Helpers::get_language_name($lang) . '(' . strtoupper($lang) . ')' }}</a>
                            </li>
                        @endforeach
                    </ul>
                    <div class="row">
                        <div class="col-12">
                            @foreach (json_decode($language) as $lang)
                                <div class="form-group {{ $lang != $default_lang ? 'd-none' : '' }} lang_form"  id="{{ $lang }}-form">
                                    <label class="input-label required">
                                        {{ \App\CentralLogics\translate('name') }} ({{ strtoupper($lang) }})
                                    </label>
                                    <input type="text" name="name[]" maxlength="21" oninput="this.value = this.value.replace(/[^A-Za-z]{2,}/g, '');" class="form-control name_field" placeholder="{{ \App\CentralLogics\translate('New Category') }}" maxlength="21"
                                            oninvalid="document.getElementById('en-link').click()">
                                </div>
                                <input type="hidden" name="lang[]" value="{{ $lang }}">
                            @endforeach
                            @else
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group lang_form" id="{{ $default_lang }}-form">
                                        <label class="input-label required">
                                            {{ \App\CentralLogics\translate('name') }} ({{ strtoupper($lang) }})
                                        </label>
                                        <input type="text" name="name[]" maxlength="21" oninput="this.value = this.value.replace(/[^A-Za-z]{2,}/g, '');" class="form-control name_field" maxlength="21"
                                                placeholder="{{ \App\CentralLogics\translate('New Category') }}" >
                                    </div>
                                    <input type="hidden" name="lang[]" value="{{ $default_lang }}">
                                    @endif
                                    <input name="position" value="0" style="display: none">
                                </div>
                                <div class="col-md-6">
                                    <div class=" from_part_2">
                                        <div class="form-group">
                                            <div class="text-center">
                                                <img class="upload-img-view" id="viewer"
                                                        src="{{ asset('assets/admin/img/400x400/img2.jpg') }}" alt="image" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" from_part_2">
                                        <label>{{ \App\CentralLogics\translate('category_Image') }}</label>
                                        <small class="text-danger"> * ( {{ \App\CentralLogics\translate('ratio') }} 3:4 )</small>
                                        <div class="custom-file">
                                            <input type="file" name="image" id="customFileEg1" class="custom-file-input"
                                                    accept=".jpg, .png, .jpeg, .bmp, .tif, .tiff|image/*"
                                                    oninvalid="document.getElementById('en-link').click()">
                                            <label class="custom-file-label" for="customFileEg1">{{ \App\CentralLogics\translate('choose file') }}</label>
                                        </div>
                                        <p id="file-result" style="color:red"></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="from_part_2 mt-7 mt-md-0 px-4">
                                        <div class="form-group">
                                            <div class="text-center">
                                                <img class="upload-img-view" id="viewer2"
                                                        src="{{ asset('assets/admin/img/900x400/img1.jpg') }}" alt="image" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="from_part_2">
                                        <label>{{ \App\CentralLogics\translate('banner image') }}</label>
                                        <small class="text-danger"> * ( {{ \App\CentralLogics\translate('ratio') }} 8:1 )</small>
                                        <div class="custom-file">
                                            <input type="file" name="banner_image" id="customFileEg2" class="custom-file-input"
                                                    accept=".jpg, .png, .jpeg, .bmp, .tif, .tiff|image/*"
                                                    oninvalid="document.getElementById('en-link').click()">
                                            <label class="custom-file-label" for="customFileEg2">{{ \App\CentralLogics\translate('choose file') }}</label>
                                        </div>
                                        <p id="file-result2" style="color:red"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-3 mt-4">
                                <button type="reset" class="btn btn-secondary">{{\App\CentralLogics\translate('reset')}}</button>
                                <button type="submit" id="submitBtn" class="btn btn-primary">{{\App\CentralLogics\translate('submit')}}</button>
                            </div>
                </form>
            </div>
            @endif
        </div>

        @if(in_array('product_view_category_table_access',$userPermissions))
        <div class="card">
            <div class="px-20 py-3">
                <div class="row gy-2 align-items-center">
                    <div class="col-lg-8 col-sm-4 col-md-6">
                        <h5 class="text-capitalize d-flex align-items-center gap-2 mb-0">
                            {{\App\CentralLogics\translate('Category Table')}}
                            <span class="badge badge-soft-dark rounded-50 fz-12">{{ $categories->total() }}</span>
                        </h5>
                    </div>
                    <div class="col-lg-4 col-sm-8 col-md-6">
                        <form action="{{url()->current()}}" method="GET">
                            <div class="input-group">
                                <input id="datatableSearch_" type="search" name="search"
                                       class="form-control"
                                       placeholder="{{translate('Search by Category')}}" aria-label="Search"
                                       value="{{$search}}" required autocomplete="off">
                                <a href="{{ url()->current() }}"><button type="button"
                                    class="btn search-refresh"><i class="tio-refresh" title="Refresh"></i>
                                    </button></a>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('search')}}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive datatable-custom">
                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                    <thead class="thead-light">
                        <tr>
                            <th>{{\App\CentralLogics\translate('SL')}}</th>
                            <th>{{\App\CentralLogics\translate('Category_Image')}}</th>
                            <th>{{\App\CentralLogics\translate('name')}}</th>
                            <th>{{\App\CentralLogics\translate('status')}}</th>
                            <th class="text-center">{{\App\CentralLogics\translate('action')}}</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach($categories as $key=>$category)
                        <tr>
                            <td>{{$categories->firstItem()+$key}}</td>
                            <td>
                                <div class="avatar-lg rounded border">
                                    <img class="img-fit rounded" src="{{ $image_path . $category['image']}}" onerror="this.src='{{asset('assets/admin/img/160x160/img2.jpg')}}'" alt="">
                                </div>
                            </td>
                            <td>{{$category['name']}}</td>
                            <td>
                                @if($category['status']==1)
                                    <label class="switcher">
                                        <input type="checkbox" class="switcher_input" {{$category['status']==1? 'checked' : ''}} id="{{$category['id']}}"
                                               onclick="location.href='{{route('admin.category.status',[$category['id'],0])}}'">
                                        <span class="switcher_control"></span>
                                    </label>
                                @else
                                    <label class="switcher">
                                        <input type="checkbox" class="switcher_input" {{$category['status']==1? 'checked' : ''}} id="{{$category['id']}}"
                                               onclick="location.href='{{route('admin.category.status',[$category['id'],1])}}'">
                                        <span class="switcher_control"></span>
                                    </label>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a class="btn btn-outline-info square-btn" href="{{route('admin.category.edit',[$category['id']])}}">
                                        <i class="tio tio-edit"  data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('edit')}}"></i>
                                    </a>
                                    <a class="btn btn-outline-danger square-btn" href="javascript:"
                                        onclick="form_alert('category-{{$category['id']}}','{{\App\CentralLogics\translate('Want to delete this ?')}}')">
                                        <i class="tio tio-delete"data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('delete')}}"></i></a>
                                </div>
                                <form action="{{route('admin.category.delete',[$category['id']])}}"
                                        method="post" id="category-{{$category['id']}}">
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
                    {!! $categories->links() !!}
                </div>
            </div>
            @if(count($categories)==0)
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
    <script>
        $(".lang_link").click(function(e){
            e.preventDefault();
            $(".lang_link").removeClass('active');
            $(".lang_form").addClass('d-none');
            $(this).addClass('active');

            let form_id = this.id;
            let lang = form_id.split("-")[0];
            console.log(lang);
            $("#"+lang+"-form").removeClass('d-none');
            if(lang == '{{$default_lang}}')
            {
                $(".from_part_2").removeClass('d-none');
            }
            else
            {
                $(".from_part_2").addClass('d-none');
            }
        });
    </script>

    <script>
        function readURL(input, viewer_id) {
            if (input.files && input.files[0]) {
            if(viewer_id=="viewer"){
            var  fileResult = document.getElementById("file-result");
            }else{
            var fileResult = document.getElementById("file-result2");
            }
            const fileSize = input.files[0].size;
            const fileMb = fileSize / 1024 ** 2;
            if (fileMb >= 1) {
            fileResult.innerHTML = "Image maximum upload size is upto 1MB";
            return false;
            }
            fileResult.innerHTML = "";

                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#'+viewer_id).attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#customFileEg1").change(function () {
            readURL(this, 'viewer');
        });
        $("#customFileEg2").change(function () {
            readURL(this, 'viewer2');
        });


// for duplicated category creation
    $("#categoryForm").on("submit", function() {
        $("#submitBtn").prop("disabled", true);
    });
    </script>
@endpush
