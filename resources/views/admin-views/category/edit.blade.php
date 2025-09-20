@extends('layouts.admin.app')

@section('title', \App\CentralLogics\translate('Update category'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/brand-setup.png')}}" alt="">
                @if($category->parent_id == 0)
                    {{\App\CentralLogics\translate('category_update')}}
                @else
                    {{\App\CentralLogics\translate('sub_category_update')}}
                @endif

            </h2>
        </div>


        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <form action="{{route('admin.category.update',[$category['id']])}}" method="post"
                              enctype="multipart/form-data">
                            @csrf
                            @php($language=\App\Model\BusinessSetting::where('key','language')->first())
                            @php($language = $language->value ?? null)
                            @php($default_lang = 'en')
                            @if($language)
                                @php($default_lang = json_decode($language)[0])
                                <ul class="nav nav-tabs mb-4 max-content">
                                    @foreach(json_decode($language) as $lang)
                                        <li class="nav-item">
                                            <a class="nav-link lang_link {{$lang == $default_lang? 'active':''}}" href="#"
                                               id="{{$lang}}-link">{{\App\CentralLogics\Helpers::get_language_name($lang).'('.strtoupper($lang).')'}}</a>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="row mb-3">
                                    <div class="col-12">
                                        @foreach(json_decode($language) as $lang)
                                            <?php
                                            if (count($category['translations'])) {
                                                $translate = [];
                                                foreach ($category['translations'] as $t) {
                                                    if ($t->locale == $lang && $t->key == "name") {
                                                        $translate[$lang]['name'] = $t->value;
                                                    }
                                                }
                                            }
                                            ?>
                                            <div class="form-group {{$lang != $default_lang ? 'd-none':''}} lang_form"
                                                 id="{{$lang}}-form">
                                                <label class="input-label required"
                                                       for="exampleFormControlInput1">{{\App\CentralLogics\translate('name')}}
                                                    ({{strtoupper($lang)}})</label>
                                                               <input type="text" name="name[]" maxlength="21" oninput="this.value = this.value.replace(/[^A-Za-z]{2,}/g, '');"
                                                       value="{{$lang==$default_lang?$category['name']:($translate[$lang]['name']??'')}}"
                                                       class="form-control" oninvalid="document.getElementById('en-link').click()"
                                                       placeholder="{{ \App\CentralLogics\translate('New Category') }}">
                                            </div>
                                            <input type="hidden" name="lang[]" value="{{$lang}}">
                                        @endforeach
                                        @else
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group lang_form" id="{{$default_lang}}-form">
                                                        <label class="input-label required"
                                                               for="exampleFormControlInput1">{{\App\CentralLogics\translate('name')}}
                                                            ({{strtoupper($lang)}})</label>
                                                        <input type="text" name="name[]" maxlength="21" value="{{$category['name']}}"
                                                               class="form-control" oninvalid="document.getElementById('en-link').click()"
                                                               placeholder="{{ \App\CentralLogics\translate('New Category') }}"  >
                                                    </div>
                                                    <input type="hidden" name="lang[]" value="{{$default_lang}}">
                                                    @endif
                                                    <input name="position" value="0" style="display: none">
                                                </div>
                                                @if($category->parent_id == 0)
                                                    <div class="col-md-6">
                                                        <div class="from_part_2">
                                                            <div class="form-group">
                                                                <div class="text-center">
                                                                    <img class="upload-img-view" id="viewer"
                                                                         onerror="this.src='{{asset('assets/admin/img/160x160/img1.jpg')}}'"
                                                                         src="{{ $image_path . $category['image']}}" alt="image" title="Choose File"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="from_part_2">
                                                            <label>{{ \App\CentralLogics\translate('category_Image') }}</label>
                                                            <small class="text-danger">* ( {{ \App\CentralLogics\translate('ratio') }} 3:4 )</small>
                                                            <div class="custom-file">
                                                                <input type="file" name="image" id="customFileEg1" class="custom-file-input"
                                                                       accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*"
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
                                                                         onerror="this.src='{{asset('assets/admin/img/900x400/img1.jpg')}}'"
                                                                         src="{{ $image_path . $category['banner_image']}}" alt="image" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="from_part_2">
                                                            <label>{{ \App\CentralLogics\translate('banner image') }}</label>
                                                            <small class="text-danger">* ( {{ \App\CentralLogics\translate('ratio') }} 8:1 )</small>
                                                            <div class="custom-file">
                                                                <input type="file" name="banner_image" id="customFileEg2" class="custom-file-input"
                                                                       accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*"
                                                                       oninvalid="document.getElementById('en-link').click()">
                                                                <label class="custom-file-label" for="customFileEg2">{{ \App\CentralLogics\translate('choose file') }}</label>
                                                            </div>
                                                            <p id="file-result2" style="color:red"></p>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="input-label"
                                                                   for="exampleFormControlSelect1">{{\App\CentralLogics\translate('main')}} {{\App\CentralLogics\translate('category')}}</label>
                                                            <select id="exampleFormControlSelect1" name="parent_id" class="form-control" required>
                                                                @foreach(\App\Model\Category::where(['position'=>0,'status'=>1])->get() as $main_category)
                                                                    <option value="{{$main_category['id']}}" {{ $main_category['id'] == $category['parent_id'] ? 'selected' : ''}}>{{$main_category['name']}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endif

                                            </div>
                                        <div class="d-flex justify-content-end gap-3">
                                            <button type="reset" class="btn btn-secondary">{{\App\CentralLogics\translate('reset')}}</button>
                                            <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('update')}}</button>
                                        </div>
                        </form>
                    </div>
                    <!-- End Table -->
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script_2')
    <script>
        $(".lang_link").click(function (e) {
            e.preventDefault();
            $(".lang_link").removeClass('active');
            $(".lang_form").addClass('d-none');
            $(this).addClass('active');

            let form_id = this.id;
            let lang = form_id.split("-")[0];
            console.log(lang);
            $("#" + lang + "-form").removeClass('d-none');
            if (lang == '{{$default_lang}}') {
                $(".from_part_2").removeClass('d-none');
            } else {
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
    </script>
@endpush
