@extends('layouts.admin.app')

@section('title', translate('Update Coupon'))

@push('css_or_js')
    <style>
        input {
            font-family: initial;
        }
    </style>
    <link href="{{asset('assets/admin/css/tags-input.min.css')}}" rel="stylesheet">
@endpush

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{ asset('assets/admin/img/icons/coupon.png') }}" alt="">
                {{ \App\CentralLogics\translate('update_coupon') }}
            </h2>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.coupon.update', [$coupon['id']]) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                         <div class ="col-12 coupon-container">
                            <div class="row">
                                <div class="col-6">
                                    <div class="col-lg-12 col-sm-6">
                                        <div class="form-group">
                                            <label
                                                class="input-label required">{{ \App\CentralLogics\translate('title') }}</label>
                                            <input type="text" name="title" value="{{ $coupon['title'] }}"
                                                class="form-control" placeholder="{{ translate('New coupon') }}"
                                                  oninput="this.value = this.value.replace(/[^A-Za-z0-9]{2,}/g, '');"
                                                  minlength="4" maxlength="21">
                                            <input type="hidden" name="id" value="{{ $coupon['id'] }}"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-6">
                                        <div class="form-group">
                                            <label class="input-label required">{{ \App\CentralLogics\translate('coupon') }}
                                                {{ \App\CentralLogics\translate('type') }}</label>
                                            <select name="coupon_type" class="form-control"
                                                onchange="coupon_type_change(this.value)">
                                                <option value="default"
                                                    {{ $coupon['coupon_type'] == 'default' ? 'selected' : '' }}>
                                                    {{ \App\CentralLogics\translate('default') }}
                                                </option>
                                                <option value="first_order"
                                                    {{ $coupon['coupon_type'] == 'first_order' ? 'selected' : '' }}>
                                                    {{ \App\CentralLogics\translate('first') }}
                                                    {{ \App\CentralLogics\translate('order') }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-sm-6" id="limit-for-user"
                                        style="display: {{ $coupon['coupon_type'] == 'first_order' ? 'none' : 'block' }}">
                                        <div class="form-group">
                                            <label class="input-label required">{{ \App\CentralLogics\translate('limit') }}
                                                {{ \App\CentralLogics\translate('for') }}
                                                {{ \App\CentralLogics\translate('same') }}
                                                {{ \App\CentralLogics\translate('user') }}</label>
                                            <input type="number" name="limit" value="{{ $coupon['limit'] }}"
                                                class="form-control" placeholder="{{ translate('EX: 10') }}"
                                                oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 3);"
                                                    min="1" max="100">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-6" id="max_users">
                                            <div class="form-group">
                                                <label
                                                    class="input-label required">{{ \App\CentralLogics\translate('max_users') }}</label>
                                                <input type="number" name="max_users" id="user-max_users"
                                                    value="{{ $coupon['max_users'] }}" class="form-control"
                                                    placeholder="{{ \App\CentralLogics\translate('EX: 10') }}"
                                                      oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 8);"
                                                    min="1" max="10000000">
                                            </div>
                                        </div>
                                    <div class="col-lg-12 col-sm-6">
                                        <div class="form-group">
                                                <div class="d-flex justify-content-between">
                                                    <label
                                                        class="input-label required">{{ \App\CentralLogics\translate('code') }}</label>
                                                    <a href="javascript:void(0)" class="float-right c1 fz-12"
                                                        onclick="generateCode()">{{ translate('generate_code') }}</a>
                                                </div>
                                                <input type="text" name="code" class="form-control" maxlength="15"
                                                    id="code" value="{{ $coupon['code'] }}"
                                                    placeholder="{{ \Illuminate\Support\Str::random(8) }}">
                                            </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            <label class="mb-0">Coupon Image</label>
                                            <i class="tio-info-outined" data-toggle="tooltip" data-placement="top"
                                                title="Choose File">
                                            </i>
                                            <small class="text-danger">* ( Ratio 4:3 )</small>
                                        </div>
                                        <div class="d-flex justify-content-center mt-4">
                                            <div class="upload-file">
                                                <input type="file" name="image" id="customFileEg1"
                                                    value="{{ $image_path . $coupon['image'] }}"
                                                    title="{{substr($coupon['image'], strrpos($coupon['image'], '/')+1)}}"
                                                    accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*"
                                                    class="upload-file__input">
                                                <div class="upload-file__img">
                                                    <img width="150" id="viewer"
                                                        onerror="this.src='{{ asset('assets/admin/img/icons/upload_img.png') }}'"
                                                        src="{{ $image_path . $coupon['image'] }}" alt="">
                                                </div>
                                                <p id="file-result" style="color:red"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label class="input-label required"
                                    for="">{{ \App\CentralLogics\translate('start') }}
                                    {{ \App\CentralLogics\translate('date') }}</label>
                                <input type="text" name="start_date" id="start_date"
                                    class="js-flatpickr form-control flatpickr-custom"
                                    placeholder="{{ translate('Select date') }}"
                                    value="{{ date('Y/m/d', strtotime($coupon['start_date'])) }}"
                                    data-hs-flatpickr-options='{ "dateFormat": "Y/m/d", "minDate": "today" }'>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label class="input-label required"
                                    for="">{{ \App\CentralLogics\translate('expire') }}
                                    {{ \App\CentralLogics\translate('date') }}</label>
                                <input type="text" name="expire_date" id="expire_date"
                                    class="js-flatpickr form-control flatpickr-custom"
                                    placeholder="{{ translate('Select date') }}"
                                    value="{{ date('Y/m/d', strtotime($coupon['expire_date'])) }}"
                                    data-hs-flatpickr-options='{
                                     "dateFormat": "Y/m/d",
                                     "minDate": "today"
                                   }'>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label class="input-label required">{{ \App\CentralLogics\translate('min') }}
                                    {{ \App\CentralLogics\translate('purchase') }}</label>
                                <input type="number" name="min_purchase" step="0.01"
                                    value="{{ $coupon['min_purchase'] }}" min="0" max="10000000"
                                    class="form-control" placeholder="{{ translate('100') }}"
                                    oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 5);">
                            </div>
                        </div>

                        <div class="col-lg-4 col-sm-6">
                            <div class="form-group">
                                <label class="input-label required">{{ \App\CentralLogics\translate('discount') }}
                                    {{ \App\CentralLogics\translate('type') }}</label>
                                <select name="discount_type" id="discount_type" class="form-control">
                                    <option value="percent" {{ $coupon['discount_type'] == 'percent' ? 'selected' : '' }}>
                                        {{ \App\CentralLogics\translate('percent') }}</option>
                                    <option value="amount" {{ $coupon['discount_type'] == 'amount' ? 'selected' : '' }}>
                                        {{ \App\CentralLogics\translate('amount') }}</option>
                                </select>
                            </div>
                        </div>


                        <div class="col-lg-4 col-sm-6" id="discount_div">
                            <div class="form-group">
                                <label class="input-label required">{{ \App\CentralLogics\translate('discount') }}</label>
                                <input type="number" min="1" max="10000000" step="0.01"  oninput="if(this.value >100) this.value = null;"
                                    value="{{ $coupon['discount'] }}" name="discount" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-lg-4 col-sm-6" id="max_discount_div">
                            <div class="form-group">
                                <label class="input-label required">{{ \App\CentralLogics\translate('max') }}
                                    {{ \App\CentralLogics\translate('discount') }} Amount </label>
                                <input type="number" min="1" max="10000000" step="0.01"
                                    value="{{ $coupon['max_discount_amt'] }}" name="max_discount_amt"
                                    oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 5);"
                                    class="form-control">
                            </div>
                        </div>
                         <div class="col-lg-12 col-sm-6">
                                <div class="form-group pt-4">
                                    <label class="input-label required" for="termsconditions">Terms and Conditions</label>
                                    <div class="col-lg-24"><input type="text"   placeholder="Enter Terms and Conditions"  class="form-control" data-role="tagsinput" name="termsconditions[]"
                                          @if($termsconditions != 'null') value="{{ $termsconditions }}" @endif></div>
                                </div>
                            </div>
                    </div>
                    <div class="d-flex justify-content-end gap-3">
                        <button type="reset" id="resetCoupons"
                            class="btn btn-secondary">{{ \App\CentralLogics\translate('Reset') }}</button>
                        <button type="submit" id="submit"
                            class="btn btn-primary">{{ \App\CentralLogics\translate('update') }}</button>
                    </div>
                </form>
            </div>
            <!-- End Table -->
        </div>
    </div>

@endsection

@push('script_2')
    <script src="{{asset('assets/admin')}}/js/tags-input.min.js"></script>
    <script>
        $(function(){
            if ($("#discount_type").val() === 'amount') {
                $("#max_discount_div").hide();
            } else if ($("#discount_type").val()  === 'percent') {
                $("#max_discount_div").show();
            }

        });
        $(function(){
            if ($("#coupon_type").val() === 'first_order') {
                $("#limit-for-user").hide();
            } else if ($("#coupon_type").val()  === 'default') {
                $("#limit-for-user").show();
            }

        });
        function readURL(input) {
            if (input.files && input.files[0]) {
                let fileResult = document.getElementById("file-result");
                const fileSize = input.files[0].size;
                const fileMb = fileSize / 1024 ** 2;
                // check file mimes
                const allowedFormats = ["image/jpeg", "image/png"];
                if (!allowedFormats.includes(input.files[0].type)) {
                    fileResult.innerHTML = "Invalid file format.Accepted formates jpeg,png only.";
                    return false;
                }
                // check file size
                if (fileMb >= 1) {
                    fileResult.innerHTML = "Branch image maximum upload size is upto 1MB";
                    return false;
                }
                fileResult.innerHTML = "";
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#viewer').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#customFileEg1").change(function() {
            readURL(this);
        });

        var bn_quill = new Quill('#editor', {
            theme: 'snow'
        });
        var characterLimit = 78;
        en_quill.on('text-change', function() {
            console.log("san = ", en_quill.getText());
            var text = en_quill.getText();
            if (text.length > characterLimit) {
                var excessCharacters = text.length - characterLimit;
                en_quill.deleteText(characterLimit, excessCharacters);
            }
        });
        var myEditor = document.querySelector('#editor');
        myEditor.addEventListener('DOMSubtreeModified', function() {
            console.log('Content changed:', editableDiv.innerHTML);
        });
    </script>

    {{-- <script>
        $(document).ready(function () {
            var selectedDiscountType = $('#discount_type').val();

            if (selectedDiscountType === 'percent') {
                $("#discount_div").show();
                $("#max_discount_div").show();
            } else if (selectedDiscountType === 'amount') {
                $("#discount_div").hide();
                $("#max_discount_div").hide();
            }
        });
    </script> --}}

    <script>
        $('#resetCoupons').click(function() {
            if ({!! json_encode($coupon['coupon_type']) !!} == 'first_order') {
                $('#limit-for-user').hide();
                $('#user-limit').removeAttr('required');
            } else {
                $('#user-limit').prop('required', true);
                $('#limit-for-user').show();
            }
            if ({!! json_encode($coupon['discount_type']) !!} === 'amount') {
                // $("#discount_div").hide();
                $("#max_discount_div").hide();

            } else if ({!! json_encode($coupon['discount_type']) !!} === 'percent') {
                // $("#discount_div").show();
                $("#max_discount_div").show();

            }
            $('.ql-editor').html('{!! $coupon['termscondition'] !!}');
        });

        $("#discount_type").change(function() {
            if (this.value === 'amount') {
                // $("#discount_div").show();
                $("#max_discount_div").hide();

            } else if (this.value === 'percent') {
                // $("#discount_div").show();
                $("#max_discount_div").show();
            }
        });
    </script>
    <script>

        function generateCode() {
            let code = Math.random().toString(36).substring(2, 12);
            $('#code').val(code)
        }

        $(document).on('ready', function() {
            // INITIALIZATION OF FLATPICKR
            // =======================================================
            $('.js-flatpickr').each(function() {
                $.HSCore.components.HSFlatpickr.init($(this));
            });
        });

        function coupon_type_change(order_type) {
            if (order_type == 'first_order') {
                $('#limit-for-user').hide();
            } else {
                $('#limit-for-user').show();
            }
        }

        $('#start_date,#expire_date').change(function() {
            let fr = $('#start_date').val();
            let to = $('#expire_date').val();
            if (fr != '' && to != '') {
                if (fr > to) {
                    $('#start_date').val('');
                    $('#expire_date').val('');
                    toastr.error('Invalid date range!', Error, {
                        CloseButton: true,
                        ProgressBar: true
                    });
                }
            }
        });

        $('#submit').on('click', () => {
            var myEditor = document.querySelector('#editor')
            $("#hiddenArea").val(myEditor.children[0].innerHTML);
        });


        $('#choice__termsconditions').on('change', function() {
            $('#customer_choice_options').html(null);
        });
    </script>
@endpush
