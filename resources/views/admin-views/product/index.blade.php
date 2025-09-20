@extends('layouts.admin.app')

@section('title', translate('Add new product'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{asset('assets/admin/css/tags-input.min.css')}}" rel="stylesheet">
@endpush

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/product.png')}}" alt="">
                {{\App\CentralLogics\translate('add_new_product')}}
            </h2>
        </div>


        <div class="row">
            <div class="col-12">
                <form action="javascript:" method="post" id="product_form"
                      enctype="multipart/form-data">
                    @csrf
                    @php($language=\App\Model\BusinessSetting::where('key','language')->first())
                    @php($language = $language->value ?? null)
                    @php($default_lang = 'bn')
                    @if($language)
                    @php($default_lang = json_decode($language)[0])
                    <ul class="nav nav-tabs mb-4 max-content">

                        @foreach(json_decode($language) as $lang)
                            <li class="nav-item">
                                <a class="nav-link lang_link {{$lang == $default_lang? 'active':''}}" href="#" id="{{$lang}}-link">{{\App\CentralLogics\Helpers::get_language_name($lang).'('.strtoupper($lang).')'}}</a>
                            </li>
                        @endforeach

                    </ul>
                    @foreach(json_decode($language) as $lang)
                    {{-- {{ $lang }} --}}
                        <div class="card mb-3 card-body {{$lang != $default_lang ? 'd-none':''}} lang_form" id="{{$lang}}-form">
                            <div class="form-group">
                                <label class="input-label required" for="{{$lang}}_name">{{\App\CentralLogics\translate('name')}} ({{strtoupper($lang)}})</label>
                                <input type="text"  name="name[]" maxlength="21" id="{{$lang}}_name" {{$lang == $default_lang? 'required':''}} oninput="this.value = this.value.replace(/[^A-Za-z]{2,}/g, '');" class="form-control" placeholder="{{ translate('New Product') }}" oninvalid="document.getElementById('en-link').click()" title="Please fill in this field">
                            </div>
                            <input type="hidden" name="lang[]" value="{{$lang}}">
                            <div class="form-group pt-4">
                                <label class="input-label required"
                                        for="{{$lang}}_description">{{\App\CentralLogics\translate('short')}} {{\App\CentralLogics\translate('description')}}  ({{strtoupper($lang)}})</label>
                                <div id="{{$lang}}_editor"></div>
                                <textarea name="description[]" style="display:none" id="{{$lang}}_hiddenArea"></textarea>
                            </div>
                            <label class="input-label required">Full Description</label>
                                    <div id=""></div>
                                <textarea id="description" {{$lang == $default_lang? 'required':''}} name="full_description" rows="8" cols="190" maxlength="250"></textarea>
                        </div>


                    @endforeach
                    @else
                        <div class="card p-4" id="{{$default_lang}}-form">
                            <div class="form-group">
                                <label class="input-label">{{\App\CentralLogics\translate('name')}} (EN)</label>
                                <input type="text" name="name[]" maxlength="21" class="form-control" placeholder="{{ translate('new_product') }}" required>
                            </div>
                            <input type="hidden" name="lang[]" value="en">
                            <div class="form-group pt-4">
                                <label class="input-label">{{\App\CentralLogics\translate('short')}} {{\App\CentralLogics\translate('description')}} (EN)</label>
                                <div id="editor"></div>
                                <textarea name="full_description" style="display:none" id="hiddenArea"></textarea>
                            </div>
                            <label class="input-label required">Full Description</label>
                                    <div id=""></div>
                                <textarea id="description" name="full_description" {{$lang == $default_lang? 'required':''}} rows="8" cols="190" maxlength="250"></textarea>
                        </div>
                    @endif

                    <div id="from_part_2">
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlInput1">{{\App\CentralLogics\translate('price')}}  {{\App\CentralLogics\Helpers::currency_symbol()}}</label>
                                            <input type="number"   oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 6);" value="1" name="price" {{$lang == $default_lang? 'required':''}}
                                                class="form-control" id="priceInput"
                                                placeholder="{{ translate('Ex : 100') }}" >

                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlInput1">{{\App\CentralLogics\translate('unit')}}</label>
                                            <select name="unit" class="form-control js-select2-custom">
                                                <option value="">---{{\App\CentralLogics\translate('select')}}---</option>
                                                <option value="kg">{{\App\CentralLogics\translate('kg')}}</option>
                                                <option value="gm">{{\App\CentralLogics\translate('gm')}}</option>
                                                <option value="ltr">{{\App\CentralLogics\translate('ltr')}}</option>
                                                <option value="pc">{{\App\CentralLogics\translate('pc')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlInput1">{{\App\CentralLogics\translate('tax')}}</label>
                                            <input type="text" id="exampleFormControlInput1" {{$lang == $default_lang? 'required':''}}    value="0"  oninput="this.value=this.value.replace(/[^0-9.]/g, ''); this.value = this.value.substring(0, 4);" this.value = this.value.substring(0, 4);" name="tax"
                                                class="form-control input-validation" placeholder="{{ translate('Ex : 7') }}" >
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlInput1">{{\App\CentralLogics\translate('tax')}} {{\App\CentralLogics\translate('type')}}</label>
                                            <select name="tax_type" class="form-control js-select2-custom">
                                                <option value="">---{{\App\CentralLogics\translate('select')}}---</option>
                                                <option value="percent">{{\App\CentralLogics\translate('percent')}}</option>
                                                <option value="amount">{{\App\CentralLogics\translate('amount')}}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlInput1">{{\App\CentralLogics\translate('discount')}}</label>
                                            <input type="text"  oninput="this.value=this.value.replace(/[^0-9.]/g, ''); this.value = this.value.substring(0, 4);" value="0" name="discount" class="form-control input-validation"
                                                placeholder="{{ translate('Ex : 100') }}" {{$lang == $default_lang? 'required':''}} >
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlInput1">{{\App\CentralLogics\translate('discount')}} {{\App\CentralLogics\translate('type')}}</label>
                                            <select name="discount_type" class="form-control js-select2-custom">
                                                <option value="">---{{\App\CentralLogics\translate('select')}}---</option>
                                                <option value="percent">{{\App\CentralLogics\translate('percent')}}</option>
                                                <option value="amount">{{\App\CentralLogics\translate('amount')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlInput1">{{\App\CentralLogics\translate('stock')}}</label>
                                            <input type="number" value="1" name="total_stock" class="form-control" maxlength="5"
                                              oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 5);"
                                                placeholder="{{ translate('Ex : 100') }}" {{$lang == $default_lang? 'required':''}} title="please fill in this field">
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlSelect1">{{\App\CentralLogics\translate('category')}}</label>
                                            <select name="category_id" class="form-control js-select2-custom"
                                                    onchange="getRequest('{{url('/')}}/admin/product/get-categories?parent_id='+this.value,'sub-categories')">
                                                <option value="">---{{\App\CentralLogics\translate('select')}}---</option>
                                                @foreach($categories as $category)
                                                    <option value="{{$category['id']}}">{{$category['name']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required"
                                                for="exampleFormControlSelect1">{{\App\CentralLogics\translate('sub_category')}}<span
                                                    class="input-label-secondary"></span></label>
                                            <select name="sub_category_id" id="sub-categories"
                                                    class="form-control js-select2-custom"
                                                    onchange="getRequest('{{url('/')}}/admin/product/get-categories?parent_id='+this.value,'sub-sub-categories')">
                                                <option value="">---{{\App\CentralLogics\translate('select')}}---</option>
                                            </select>
                                        </div>
                                    </div>
                                    {{--<div class="col-md-4 col-6">
                                        <div class="form-group">
                                            <label class="input-label" for="exampleFormControlSelect1">Sub Sub Category<span
                                                    class="input-label-secondary"></span></label>
                                            <select name="sub_sub_category_id" id="sub-sub-categories"
                                                    class="form-control js-select2-custom">

                                            </select>
                                        </div>
                                    </div>--}}

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="input-label">
                                                {{\App\CentralLogics\translate('Ingredients')}}
                                                <span class="input-label-secondary"></span>
                                            </label>
                                            <div class="col-lg-24"><input type="text" placeholder="{{\App\CentralLogics\translate('Enter Ingredients')}}" data-role="tagsinput" name="ingredient" >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="input-label">
                                                {{\App\CentralLogics\translate('select_adons')}}
                                                <span class="input-label-secondary"></span>
                                            </label>
                                            <select name="addons[]" id="choice_addons" title="please fill in this field"
                                                    class="form-control js-select2-custom"
                                                    multiple="multiple">
                                                @foreach(\App\Model\Product::where('is_addons','1')->orderBy('id')->get() as $products)
                                                    <option value="{{$products['id']}}">{{$products['name']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="input-label">
                                                {{\App\CentralLogics\translate('select_attributes')}}
                                                <span class="input-label-secondary"></span>
                                            </label>
                                            <select name="attribute_id[]" id="choice_attributes" title="Please fill in this field"
                                                    class="form-control js-select2-custom"
                                                    multiple="multiple">
                                                @foreach(\App\Model\Attribute::orderBy('name')->get() as $attribute)
                                                    <option value="{{$attribute['id']}}">{{$attribute['name']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="customer_choice_options mb-4" id="customer_choice_options"></div>
                                        <div class="variant_combination mb-4" id="variant_combination"></div>
                                        <div class="">
                                            <div class="mb-2">
                                                <label class="text-capitalize">{{\App\CentralLogics\translate('product_image')}}</label>
                                                <small class="text-danger"> * ( {{\App\CentralLogics\translate('ratio')}} 4:3 )</small>
                                            </div>
                                            <div class="row" id="coba" title="Choose File"></div>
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
                                                                <input type="checkbox" class="switcher_input" name="special_menu" id="special_menu">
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
                                                                <input type="checkbox" class="switcher_input" name="is_veg" id="is_veg">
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
                                                                <input type="checkbox" class="switcher_input" name="is_addons" id="is_addons">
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
                                                                <input type="checkbox" class="switcher_input" name="chef_choice" id="chef_choice">
                                                                <span class="switcher_control"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="d-flex justify-content-end gap-3">
                                            <button type="reset" id="resetButton" class="btn btn-secondary">{{\App\CentralLogics\translate('reset')}}</button>
                                            <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('submit')}}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('script')

@endpush

@push('script_2')
    <script src="{{asset('assets/admin/js/spartan-multi-image-picker.js')}}"></script>
    <script>
        $('#resetButton').click(function () {
            $.each($('#coba').children(), function(key, child) {
                if(!$(child).hasClass('reader')){
                    $(child).remove();
                }
            });
            $('.ql-editor').html('');
            $('.bootstrap-tagsinput span').remove();
            $('#customer_choice_options').html('');
            $('#variant_combination').html('');
            $('.select2-selection__rendered').attr('title',"---{{\App\CentralLogics\translate('select')}}---").html("<span>---{{\App\CentralLogics\translate('select')}}---</span>");
        });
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
                groupClassName: 'col-auto',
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
    </script>
    <script>
            $(document).ready(function() {
                $('#priceInput').on('input', function() {
                    var inputValue = $(this).val();
                    if (!/^\d{9}$/.test(inputValue)) {
                        $(this).val(inputValue.slice(0, 6));
                    }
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

    <script>
        $(document).on('ready', function () {
            $('.js-select2-custom').each(function () {
                var select2 = $.HSCore.components.HSSelect2.init($(this));
            });
        });
    </script>

    <script src="{{asset('assets/admin')}}/js/tags-input.min.js"></script>

    <script>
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
        var en_quill = new Quill('#{{$lang}}_editor', {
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
        var bn_quill = new Quill('#editor', {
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
                url: '{{route('admin.product.store')}}',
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
                        toastr.success('{{ translate("product uploaded successfully!") }}', {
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


