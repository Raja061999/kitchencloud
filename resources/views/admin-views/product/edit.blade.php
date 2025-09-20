@extends('layouts.admin.app')

@section('title', translate('Update product'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{asset('assets/admin/css/tags-input.min.css')}}" rel="stylesheet">

@endpush

@section('content')
        <!-- Page Header -->
        <div class="content container-fluid">
            <div class="mb-3">
                <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                    <i class="tio-edit"></i>
                    {{-- <img width="20" src="{{asset('assets/admin/img/icons/product.png')}}" alt=""> --}}
                    {{\App\CentralLogics\translate('product')}} {{\App\CentralLogics\translate('update')}}
                </h2>
            </div>
        <!-- End Page Header -->
            <div class="row gx-2 gx-lg-3">
                <div class="col-sm-12 col-lg-12 mb-3 mb-lg-2">
                    <form action="javascript:" method="post" id="product_form"
                        enctype="multipart/form-data">
                        @csrf
                        @php($language=\App\Model\BusinessSetting::where('key','language')->first())
                        @php($language = $language->value ?? null)
                        @if($language)
                            <ul class="nav nav-tabs mb-4">

                                @foreach(json_decode($language) as $lang)
                                    <li class="nav-item">
                                        <a class="nav-link lang_link {{$lang == 'en'? 'active':''}}" href="#" id="{{$lang}}-link">{{\App\CentralLogics\Helpers::get_language_name($lang).'('.strtoupper($lang).')'}}</a>
                                    </li>
                                @endforeach

                            </ul>
                            @foreach(json_decode($language) as $lang)
                                <?php
                                if(count($product['translations'])){
                                    $translate = [];
                                    foreach($product['translations'] as $t)
                                    {

                                        if($t->locale == $lang && $t->key=="name"){
                                            $translate[$lang]['name'] = $t->value;
                                        }
                                        if($t->locale == $lang && $t->key=="description"){
                                            $translate[$lang]['description'] = $t->value;
                                        }

                                    }
                                }
                                ?>
                                <div class="card p-4 {{$lang != 'en'? 'd-none':''}} lang_form" id="{{$lang}}-form">
                                    <div class="form-group">
                                        <label class="input-label required" for="{{$lang}}_name">{{\App\CentralLogics\translate('name')}} ({{strtoupper($lang)}})</label>
                                        <input type="text" name="name[]" maxlength="21" id="{{$lang}}_name" oninput="this.value = this.value.replace(/[^A-Za-z]{2,}/g, '');" value="{{$translate[$lang]['name']??$product['name']}}" class="form-control" placeholder="New Product" >
                                    </div>
                                    <input type="hidden" name="lang[]" value="{{$lang}}">
                                    <div class="form-group pt-4">
                                        <label class="input-label required"
                                            for="{{$lang}}_description">{{\App\CentralLogics\translate('short')}} {{\App\CentralLogics\translate('description')}}  ({{strtoupper($lang)}})</label>
                                        <div id="{{$lang}}_editor" style="min-height: 15rem;">{!! $translate[$lang]['description']??$product['description'] !!}</div>
                                        <textarea name="description[]" style="display:none" id="{{$lang}}_hiddenArea"></textarea>
                                    </div>
                                    <label class="input-label required">Full Description</label>
                                        <div id=""></div>
                                    <textarea id="description" name="full_description"  rows="8" cols="190" maxlength="250" >{{$product['full_description']}}</textarea>
                                </div>
                            @endforeach
                        @else
                            <div class="card p-4" id="english-form">
                                <div class="form-group">
                                    <label class="input-label" for="exampleFormControlInput1">{{\App\CentralLogics\translate('name')}} (EN)</label>
                                    <input type="text" name="name[]" maxlength="21" value="{{$product['name']}}" class="form-control" placeholder="New Product" required>
                                </div>
                                <input type="hidden" name="lang[]" value="en">
                                <div class="form-group pt-4">
                                    <label class="input-label"
                                        for="exampleFormControlInput1">{{\App\CentralLogics\translate('short')}} {{\App\CentralLogics\translate('description')}} (EN)</label>
                                    <div id="editor" style="min-height: 15rem;">{!! $product['description'] !!}</div>
                                    <textarea name="description[]" style="display:none" id="hiddenArea"></textarea>
                                </div>
                                <label class="input-label">Full Description</label>
                                        <div id=""></div>
                                    <textarea id="description" name="full_description" rows="8" cols="190" maxlength="250" value={{$product["full_description"]}} ></textarea>
                            </div>
                        @endif
                        <div class="card mb-6">
                            <div class="card-body">
                                <div id="from_part_2">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                            for="exampleFormControlInput1">{{\App\CentralLogics\translate('price')}}  {{\App\CentralLogics\Helpers::currency_symbol()}}</label>
                                                <input type="number" value="{{$product['price']}}"  name="price"
                                                    id="priceInput"   class="form-control"  oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 6);" value="1" name="price"
                                                    placeholder="Ex : 100" >
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                    for="exampleFormControlInput1">{{\App\CentralLogics\translate('unit')}}</label>
                                                <select name="unit" class="form-control js-select2-custom">
                                                    <option value="kg" {{$product['unit']=='kg'?'selected':''}}>
                                                        {{\App\CentralLogics\translate('kg')}}
                                                    </option>
                                                    <option value="gm" {{$product['unit']=='gm'?'selected':''}}>
                                                        {{\App\CentralLogics\translate('gm')}}
                                                    </option>
                                                    <option value="ltr" {{$product['unit']=='ltr'?'selected':''}}>
                                                        {{\App\CentralLogics\translate('ltr')}}
                                                    </option>
                                                    <option value="pc" {{$product['unit']=='pc'?'selected':''}}>
                                                        {{\App\CentralLogics\translate('pc')}}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                    for="exampleFormControlInput1">{{\App\CentralLogics\translate('tax')}}</label>
                                                <input type="text" value="{{$product['tax']}}"  oninput="this.value=this.value.replace(/[^0-9.]/g, ''); this.value = this.value.substring(0, 4);" value="1" name="tax"
                                                    class="form-control input-validation" placeholder="Ex : 7" >
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                    for="exampleFormControlInput1">{{\App\CentralLogics\translate('tax')}} {{\App\CentralLogics\translate('type')}}</label>
                                                <select name="tax_type" class="form-control js-select2-custom">
                                                    <option
                                                        value="percent" {{$product['tax_type']=='percent'?'selected':''}}>{{\App\CentralLogics\translate('percent')}}
                                                    </option>
                                                    <option
                                                        value="amount" {{$product['tax_type']=='amount'?'selected':''}}>{{\App\CentralLogics\translate('amount')}}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                    for="exampleFormControlInput1">{{\App\CentralLogics\translate('discount')}}</label>
                                                <input type="text" min="0" value="{{$product['discount']}}"
                                                    name="discount" class="form-control input-validation"
                                                    oninput="this.value=this.value.replace(/[^0-9.]/g, ''); this.value = this.value.substring(0, 4);"
                                                    placeholder="Ex : 100" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                    for="exampleFormControlInput1">{{\App\CentralLogics\translate('discount')}} {{\App\CentralLogics\translate('type')}}</label>
                                                <select name="discount_type" class="form-control js-select2-custom">
                                                    <option value="percent" {{$product['discount_type']=='percent'?'selected':''}}>
                                                        {{\App\CentralLogics\translate('percent')}}
                                                    </option>
                                                    <option value="amount" {{$product['discount_type']=='amount'?'selected':''}}>
                                                        {{\App\CentralLogics\translate('amount')}}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-4">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                    for="exampleFormControlInput1">{{\App\CentralLogics\translate('stock')}}</label>
                                                <input type="number" oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 4);" value="{{$product['total_stock']}}" name="total_stock" class="form-control"
                                                    placeholder="Ex : 100">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                    for="exampleFormControlSelect1">{{\App\CentralLogics\translate('category')}}</label>
                                                <select name="category_id" id="category-id" class="form-control js-select2-custom"
                                                        onchange="getRequest('{{url('/')}}/admin/product/get-categories?parent_id='+this.value,'sub-categories')">
                                                        <option value="" >--Select--</option>
                                                    @foreach($categories as $category)
                                                        <option
                                                            value="{{$category['id']}}" {{ $category->id==$product_category[0]->id ? 'selected' : ''}} >{{$category['name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-6">
                                            <div class="form-group">
                                                <label class="input-label required"
                                                    for="exampleFormControlSelect1">{{\App\CentralLogics\translate('sub_category')}}<span
                                                        class="input-label-secondary"></span></label>
                                                <select name="sub_category_id" id="sub-categories"
                                                        data-id="{{count($product_category)>=2?$product_category[1]->id:''}}"
                                                        class="form-control js-select2-custom"
                                                        onchange="getRequest('{{url('/')}}/admin/product/get-categories?parent_id='+this.value,'sub-sub-categories')">

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 mt-2 mb-2">
                                            <div class="choice_ingredient" id="choice_ingredient">
                                                @include('admin-views.product.partials._ingredients',['ingredient'=>$ingredient])
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-2 mb-2">
                                            <div class="form-group">
                                                <label class="input-label">
                                                    {{\App\CentralLogics\translate('select_adons')}}
                                                    <span class="input-label-secondary"></span>
                                                </label>
                                                <select name="addons[]" id="choice_addons"
                                                        class="form-control js-select2-custom"
                                                        multiple="multiple">
                                                    @foreach(\App\Model\Product::where('is_addons','1')->orderBy('id')->get() as $products)
                                                        <option value="{{$products['id']}}" {{is_array(json_decode($product['addons'],true)) && in_array($products->id,json_decode($product['addons'],true))?'selected':''}}>{{$products['name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="input-label"
                                                    for="exampleFormControlSelect1">{{\App\CentralLogics\translate('attribute')}}<span
                                                        class="input-label-secondary"></span></label>
                                                <select name="attribute_id[]" id="choice_attributes"
                                                        class="form-control js-select2-custom"
                                                        multiple="multiple">
                                                    @foreach(\App\Model\Attribute::orderBy('name')->get() as $attribute)
                                                        <option
                                                            value="{{$attribute['id']}}" {{in_array($attribute->id,json_decode($product['attributes'],true))?'selected':''}}>{{$attribute['name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-2 mb-2">
                                            <div class="customer_choice_options" id="customer_choice_options">
                                                @include('admin-views.product.partials._choices',['choice_no'=>json_decode($product['attributes']),'choice_options'=>json_decode($product['choice_options'],true)])
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-2 mb-2">
                                            <div class="variant_combination" id="variant_combination">
                                                @include('admin-views.product.partials._edit-combinations',['combinations'=>json_decode($product['variations'],true)])
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>{{\App\CentralLogics\translate('product')}} {{\App\CentralLogics\translate('image')}}</label><small
                                            style="color: red">* ( {{\App\CentralLogics\translate('ratio')}} 4:3 )</small>
                                        <div>
                                            <div class="row mb-3">
                                                @foreach(json_decode($product['image'],true) as $img)
                                                    <div class="col-3">
                                                        <img style="height: 200px;width: 100%"
                                                            src="{{$image_path . $img}}">
                                                        <a href="{{route('admin.product.remove-image',[$product['id'],str_replace('product/', '', $img)])}}"
                                                        style="margin-top: -35px;border-radius: 0"
                                                        class="btn btn-danger btn-block btn-sm">{{translate('Remove')}}</a>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="row" id="coba"></div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-lg-6 col-sm-6">
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <div class="border gap-2 rounded border-primary px-4 py-3 d-flex justify-content-between">
                                                        <h5 class="mb-0 d-flex text-primary">
                                                            {{'Special Menu'}}
                                                        </h5>
                                                        <label class="switcher">
                                                            <input type="checkbox" class="switcher_input" name="special_menu" id="special_menu" value="1" @if ($product->special_menu == 1) checked @endif>
                                                            <span class="switcher_control"></span>
                                                        </label>
                                                    </div>
                                                    <p class="mb-0 mt-2">{{'* By turning on Special Menu this product will get listed on Home*'}}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-6">
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <div class="border gap-2 rounded border-primary px-4 py-3 d-flex justify-content-between">
                                                        <h5 class="mb-0 d-flex text-primary">
                                                            {{'Is Veg'}}
                                                        </h5>
                                                        <label class="switcher">
                                                            <input type="checkbox" class="switcher_input" name="is_veg" id="is_veg" value="1" @if ($product->is_veg == 1) checked @endif>
                                                            <span class="switcher_control"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-6">
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <div class="border gap-2 rounded border-primary px-4 py-3 d-flex justify-content-between">
                                                        <h5 class="mb-0 d-flex text-primary">
                                                            {{'Is Addons'}}
                                                        </h5>
                                                        <label class="switcher">
                                                            <input type="checkbox" class="switcher_input" name="is_addons" id="is_addons" value="1" @if ($product->is_addons == 1) checked @endif>
                                                            <span class="switcher_control"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-lg-6 col-sm-6">
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <div class="border gap-2 rounded border-primary px-4 py-3 d-flex justify-content-between">
                                                        <h5 class="mb-0 d-flex text-primary">
                                                            {{"Chef's  Choice"}}
                                                        </h5>
                                                        <label class="switcher">
                                                            <input type="checkbox" class="switcher_input" name="chef_choice" id="chef_choice" value="1" @if ($product->chef_choice == 1) checked @endif>
                                                            <span class="switcher_control"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                            <div class="d-flex justify-content-end gap-3">
                                <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('submit')}}</button>
                            </div>
                                </div>
                        </div>
                    </form>
                </div>
            </div>

@endsection

@push('script')

@endpush

@push('script_2')
    <script src="{{asset('assets/admin/js/spartan-multi-image-picker.js')}}"></script>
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
            if(lang == 'en')
            {
                $("#from_part_2").removeClass('d-none');
            }
            else
            {
                $("#from_part_2").addClass('d-none');
            }


        })
    </script>
    <script type="text/javascript">
        $(function () {
            $("#coba").spartanMultiImagePicker({
                fieldName: 'images[]',
                maxCount: 4,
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

    <script>
        function getRequest(route, id) {
            $.get({
                url: route,
                dataType: 'json',
                success: function (data) {
                    $('#' + id).empty().append(data.options);
                },
            });
        }

        $(document).ready(function () {
            setTimeout(function () {
                let category = $("#category-id").val();
                let sub_category = '{{count($product_category)>=2?$product_category[1]->id:''}}';
                let sub_sub_category = '{{count($product_category)>=3?$product_category[2]->id:''}}';
                getRequest('{{url('/')}}/admin/product/get-categories?parent_id=' + category + '&&sub_category=' + sub_category, 'sub-categories');
                getRequest('{{url('/')}}/admin/product/get-categories?parent_id=' + sub_category + '&&sub_category=' + sub_sub_category, 'sub-sub-categories');
            }, 1000)
        });
    </script>

    <script>
        $(document).on('ready', function () {
            $('.js-select2-custom').each(function () {
                var select2 = $.HSCore.components.HSSelect2.init($(this));
            });
        });
        $('.input-validation').on('keyup', function(){
            $(this).val($(this).val().replace(/[^0-9.]/g, ''));
            var dotCount = ($(this).val().match(/\./g) || []).length;
            if (dotCount > 1) {
                var value = $(this).val();
                var lastDotIndex = value.lastIndexOf('.');
                $(this).val(value.substring(0, lastDotIndex) + value.substring(lastDotIndex + 1));
            }
        });
    </script>

    <script src="{{asset('assets/admin')}}/js/tags-input.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#priceInput').on('input', function() {
                    var inputValue = $(this).val();
                    if (!/^\d{9}$/.test(inputValue)) {
                        $(this).val(inputValue.slice(0, 6));
                    }
                });
            });
</script>

    <script>
        $('#choice_ingredient').on('change', function () {
            $('#customer_choice_options').html(null);
        });

        $('#choice_attributes').on('change', function () {
            $('#customer_choice_options').html(null);
            $.each($("#choice_attributes option:selected"), function () {
                add_more_customer_choice_option($(this).val(), $(this).text());
            });
        });

        function add_more_customer_choice_option(i, name) {
            let n = name.split(' ').join('');
            $('#customer_choice_options').append('<div class="row"><div class="col-md-3"><input type="hidden" name="choice_no[]" value="' + i + '"><input type="text" class="form-control" name="choice[]" value="' + n + '" placeholder="Choice Title" readonly></div><div class="col-lg-9"><input type="text" class="form-control" name="choice_options_' + i + '[]" placeholder="Enter choice values" data-role="tagsinput" onchange="combination_update()"></div></div>');
            $("input[data-role=tagsinput], select[multiple][data-role=tagsinput]").tagsinput();
        }

        function combination_update() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: '{{route('admin.product.variant-combination')}}',
                data: $('#product_form').serialize(),
                success: function (data) {
                    $('#variant_combination').html(data.view);
                    if (data.length > 1) {
                        $('#quantity').hide();
                    } else {
                        $('#quantity').show();
                    }
                }
            });
        }
    </script>

    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

    <script>
        @if($language)
        @foreach(json_decode($language) as $lang)
        var {{$lang}}_quill = new Quill('#{{$lang}}_editor', {
            theme: 'snow'
        });
        var characterLimit = 78;
        en_quill.on('text-change', function() {
            console.log("san = ",en_quill.getText());
            var text = en_quill.getText();
            if (text.length > characterLimit) {
                    var excessCharacters = text.length - characterLimit;
                    en_quill.deleteText(characterLimit, excessCharacters);
            }
        });
        @endforeach
        @else
        var en_quill = new Quill('#editor', {
            theme: 'snow'
        });
        var characterLimit = 78;
        en_quill.on('text-change', function() {
            console.log("san = ",en_quill.getText());
            var text = en_quill.getText();
            if (text.length > characterLimit) {
                    var excessCharacters = text.length - characterLimit;
                    en_quill.deleteText(characterLimit, excessCharacters);
            }
        });
        @endif

        $('#product_form').on('submit', function (e) {
            e.preventDefault();
            var specialMenuValue = $('#special_menu').is(':checked') ? 1 : 0;

            @if($language)
            @foreach(json_decode($language) as $lang)
            var {{$lang}}_myEditor = document.querySelector('#{{$lang}}_editor')
            $("#{{$lang}}_hiddenArea").val({{$lang}}_myEditor.children[0].innerHTML);
            @endforeach
            @else
            var myEditor = document.querySelector('#editor')
            $("#hiddenArea").val(myEditor.children[0].innerHTML);
            @endif
            var formData = new FormData(this);
            formData.append('special_menu', specialMenuValue);


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.post({
                url: '{{route('admin.product.update',[$product['id']])}}',
                // data: $('#product_form').serialize(),
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function (data) {
                    if (data.errors) {
                        for (var i = 0; i < data.errors.length; i++) {
                            toastr.error(data.errors[i].message, {
                                CloseButton: true,
                                ProgressBar: true
                            });
                        }
                    } else {
                        toastr.success('{{ translate("product updated successfully!") }}', {
                            CloseButton: true,
                            ProgressBar: true
                        });
                        setTimeout(function () {
                            location.href = '{{route('admin.product.list')}}';
                        }, 2000);
                    }
                }
            });
        });
    </script>
    <script>
        function update_qty() {
            var total_qty = 0;
            var qty_elements = $('input[name^="stock_"]');
            for(var i=0; i<qty_elements.length; i++)
            {
                total_qty += parseInt(qty_elements.eq(i).val());
            }
            if(qty_elements.length > 0)
            {
                $('input[name="total_stock"]').attr("readonly", true);
                $('input[name="total_stock"]').val(total_qty);
                console.log(total_qty)
            }
            else{
                $('input[name="total_stock"]').attr("readonly", false);
            }
        }
    </script>
@endpush
