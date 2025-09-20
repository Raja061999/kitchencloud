@extends('layouts.admin.app')

@section('title', \App\CentralLogics\translate('Add new coupon'))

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
                {{ \App\CentralLogics\translate('add_new_coupon') }}
            </h2>
        </div>

        @if (in_array('add_coupon_access', $userPermissions))
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.coupon.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                        <div class ="col-12 coupon-container">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="col-lg-12 col-sm-6">
                                            <div class="form-group">
                                                <label
                                                    class="input-label required">{{ \App\CentralLogics\translate('title') }}</label>
                                                <input type="text" name="title" value="{{ old('title') }}"
                                                    class="form-control"
                                                    placeholder="{{ \App\CentralLogics\translate('New coupon') }}"
                                                    oninput="this.value = this.value.replace(/[^A-Za-z0-9]{2,}/g, '');"
                                                    maxlength="21">
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-6">
                                            <div class="form-group">
                                                <label
                                                    class="input-label required">{{ \App\CentralLogics\translate('coupon') }}
                                                    {{ \App\CentralLogics\translate('type') }}</label>
                                                <select name="coupon_type" class="form-control" id="coupon_type"
                                                    onchange="coupon_type_change(this.value)">
                                                    <option value="default">{{ \App\CentralLogics\translate('default') }}
                                                    </option>
                                                    <option value="first_order" {{ old('coupon_type') == 'first_order' ? 'selected' : '' }}>
                                                        {{ \App\CentralLogics\translate('first order') }}</option>


                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-6" id="limit-for-user">
                                            <div class="form-group">
                                                <label
                                                    class="input-label required">{{ \App\CentralLogics\translate('limit') }}
                                                    {{ \App\CentralLogics\translate('for') }}
                                                    {{ \App\CentralLogics\translate('same') }}
                                                    {{ \App\CentralLogics\translate('user') }}</label>
                                                <input type="number" name="limit" id="user-limit"
                                                    value="{{ old('limit') }}" class="form-control"
                                                    placeholder="{{ \App\CentralLogics\translate('EX: 10') }}"
                                                    oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 3);"
                                                     min="1" max="100">
                                            </div>
                                        </div>

                                        <div class="col-lg-12 col-sm-6" id="max_users">
                                            <div class="form-group">
                                                <label
                                                    class="input-label required">{{ \App\CentralLogics\translate('max_users') }}</label>
                                                <input type="number" name="max_users" id="user-max_users"
                                                    value="{{ old('max_users') }}" class="form-control"
                                                    placeholder="{{ \App\CentralLogics\translate('EX: 10') }}"
                                                    oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 8);"
                                                    >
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
                                                    id="code" value="{{ old('code') }}"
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
                                                        accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*"
                                                        class="upload-file__input">
                                                    <div class="upload-file__img">
                                                        <img width="150" id="viewer"
                                                            src="{{ asset('assets/admin/img/icons/upload_img.png') }}"
                                                            alt="">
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
                                    <label class="input-label required">{{ \App\CentralLogics\translate('start') }}
                                        {{ \App\CentralLogics\translate('date') }}</label>
                                    <input type="text" name="start_date" id="start_date"
                                        class="js-flatpickr form-control flatpickr-custom"
                                        placeholder="{{ translate('Select date') }}"
                                        data-hs-flatpickr-options='{ "dateFormat": "Y/m/d", "minDate": "today" }'
                                        value="{{ old('start_date') }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="form-group">
                                    <label class="input-label required">{{ \App\CentralLogics\translate('expire') }}
                                        {{ \App\CentralLogics\translate('date') }}</label>
                                    <input type="text" name="expire_date" id="expire_date"
                                        class="js-flatpickr form-control flatpickr-custom"
                                        placeholder="{{ translate('Select date') }}"
                                        data-hs-flatpickr-options='{ "dateFormat": "Y/m/d", "minDate": "today" }'
                                        value="{{ old('expire_date') }}">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-6">
                                <div class="form-group">
                                    <label class="input-label required">{{ \App\CentralLogics\translate('min') }}
                                        {{ \App\CentralLogics\translate('purchase') }}</label>
                                    <input type="number" step="0.01" name="min_purchase"
                                        value="{{ old('min_purchase') }}"
                                        oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 5);"
                                        class="form-control" placeholder="{{ \App\CentralLogics\translate('100') }}">
                                </div>
                            </div>

                           <div class="col-lg-4 col-sm-6">
                                <div class="form-group">
                                    <label class="input-label required">
                                        {{ \App\CentralLogics\translate('discount') }}
                                        {{ \App\CentralLogics\translate('type') }}
                                    </label>
                                    <select name="discount_type" id="discount_type" class="form-control">
                                        <option value="percent" {{ old('discount_type') == 'percent' ? 'selected' : '' }}>
                                            {{ \App\CentralLogics\translate('percent') }}
                                        </option>
                                        <option value="amount" {{ old('discount_type') == 'amount' ? 'selected' : '' }}>
                                            {{ \App\CentralLogics\translate('amount') }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-6">
                                <div class="form-group">
                                    <label
                                        class="input-label required">{{ \App\CentralLogics\translate('discount') }}</label>
                                    <input type="number" step="0.01" min="1" max="100" oninput="if(this.value >100) this.value = null;" name="discount"
                                        value="{{ old('discount') }}" class="form-control">
                                </div>
                            </div>

                            <div class="col-lg-4 col-sm-6" id="max_discount_div">
                                <div class="form-group">
                                    <label class="input-label required">{{ \App\CentralLogics\translate('max') }}
                                        {{ \App\CentralLogics\translate('discount') }} Amount</label>
                                    <input type="number" step="0.01" min="1"
                                        value="{{ old('max_discount_amt') }}" max="10000000" name="max_discount_amt"
                                         oninput="this.value=this.value.replace(/^0|[^0-9]/g, ''); this.value = this.value.substring(0, 5);"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12 col-sm-6">
                                <div class="form-group pt-4">
                                    <label class="input-label required" for="termsconditions">Terms and Conditions</label>
                                    <div class="col-lg-24">
                                        <input name="termsconditions" type="text" class="form-control" placeholder="Enter Terms and Conditions" data-role="tagsinput" value="{{ old('termsconditions') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-3">
                            <button type="reset"
                                class="btn btn-secondary" id="resetCoupons">{{ \App\CentralLogics\translate('Reset') }}</button>
                            <button type="submit"
                                class="btn btn-primary" id="submit">{{ \App\CentralLogics\translate('submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if (in_array('view_coupon_table_access', $userPermissions))
            <div class="card mt-3">
                <div class="px-20 py-3">
                    <div class="row gy-2 align-items-center">
                        <div class="col-sm-4">
                            <h5 class="text-capitalize d-flex align-items-center gap-2 mb-0">
                                {{ \App\CentralLogics\translate('coupon_table') }}
                                <span class="badge badge-soft-dark rounded-50 fz-12">{{ $coupons->total() }}</span>
                            </h5>
                        </div>
                        <div class="col-sm-8">
                            <div class="d-flex flex-wrap justify-content-sm-end gap-2">
                                <form action="#" method="GET">
                                    <div class="input-group">
                                        <input id="datatableSearch_" type="search" name="search" class="form-control"
                                            placeholder="{{ translate('Search by Title') }}" aria-label="Search"
                                            value="{{ $search }}" autocomplete="off">
                                        <div class="input-group-append">
                                            <button type="submit"
                                                class="btn btn-primary">{{ \App\CentralLogics\translate('search') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive datatable-custom">
                    <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                        <thead class="thead-light">
                            <tr>
                                <th>{{ \App\CentralLogics\translate('SL') }}</th>
                                <th>{{ \App\CentralLogics\translate('title') }}</th>
                                <th>{{ \App\CentralLogics\translate('code') }}</th>
                                <th>{{ \App\CentralLogics\translate('min') }}
                                    {{ \App\CentralLogics\translate('purchase') }}</th>
                                <th>{{ \App\CentralLogics\translate('max') }}
                                    {{ \App\CentralLogics\translate('discount') }}</th>
                                <th>{{ \App\CentralLogics\translate('discount') }}</th>
                                <th>{{ \App\CentralLogics\translate('discount') }}
                                    {{ \App\CentralLogics\translate('type') }}</th>
                                <th>{{ \App\CentralLogics\translate('start') }} {{ \App\CentralLogics\translate('date') }}
                                </th>
                                <th>{{ \App\CentralLogics\translate('expire') }}
                                    {{ \App\CentralLogics\translate('date') }}</th>
                                <th>{{ \App\CentralLogics\translate('status') }}</th>
                                <th class="text-center">{{ \App\CentralLogics\translate('action') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($coupons as $key => $coupon)
                                <tr>
                                    <td>{{ $coupons->firstItem() + $key }}</td>
                                    <td>{{ $coupon['title'] }}</td>
                                    <td>{{ $coupon['code'] }}</td>
                                    <td>{{ $coupon['min_purchase']}}</td>
                                    <td>{{$coupon['max_discount_amt'] }}
                                    </td>
                                    <td>{{ $coupon['discount'] }}</td>
                                    <td>{{ translate($coupon['discount_type']) }}</td>
                                    <td>{{ date('d-m-Y', strtotime($coupon['start_date'])) }}</td>
                                    <td>{{ date('d-m-Y', strtotime($coupon['expire_date'])) }}</td>
                                    <td>
                                        @if ($coupon['status'] == 1)
                                            <label class="switcher">
                                                <input type="checkbox" class="switcher_input" checked
                                                    id="{{ $coupon['id'] }}"
                                                    onclick="location.href='{{ route('admin.coupon.status', [$coupon['id'], 0]) }}'">
                                                <span class="switcher_control"></span>
                                            </label>
                                        @else
                                            <label class="switcher">
                                                <input type="checkbox" class="switcher_input" id="{{ $coupon['id'] }}"
                                                    onclick="location.href='{{ route('admin.coupon.status', [$coupon['id'], 1]) }}'">
                                                <span class="switcher_control"></span>
                                            </label>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-outline-warning square-btn" id="coupon_details"
                                                href="#" data-toggle="modal" onclick="get_details(this)"
                                                data-id="{{ $coupon['id'] }}" data-toggle="modal"
                                                data-target="#exampleModalCenter">
                                                <i class="tio-invisible"></i>
                                            </a>

                                            <a class="btn btn-outline-info square-btn"
                                                href="{{ route('admin.coupon.update', [$coupon['id']]) }}"><i
                                                    class="tio tio-edit"></i>
                                            </a>
                                            <a class="btn btn-outline-danger square-btn" href="javascript:"
                                                onclick="form_alert('coupon-{{ $coupon['id'] }}','{{ \App\CentralLogics\translate('Want to delete this attribute ?') }}')"><i
                                                    class="tio tio-delete"></i>
                                            </a>
                                        </div>
                                        <form action="{{ route('admin.coupon.delete', [$coupon['id']]) }}" method="post"
                                            id="coupon-{{ $coupon['id'] }}">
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
                        {!! $coupons->links() !!}
                    </div>
                </div>
                @if (count($coupons) == 0)
                    <div class="text-center p-4">
                        <img class="mb-3" src="{{ asset('assets/admin') }}/svg/illustrations/sorry.svg"
                            alt="Image Description" style="width: 7rem;">
                        <p class="mb-0">{{ translate('No data to show') }}</p>
                    </div>
                @endif
            </div>
    </div>

    <div class="modal fade" id="quick-view" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered coupon-details" role="document">
            <div class="modal-content" id="quick-view-modal">
            </div>
        </div>
    </div>
    @endif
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
    </script>
    <script>
            var myEditor = document.querySelector('#editor');
            myEditor.addEventListener('DOMSubtreeModified', function() {
                 console.log('Content changed:', editableDiv.innerHTML);
         });
    </script>
    <script>
        $('#resetCoupons').click(function(){
            $('#user-limit').prop('required', true);
            $('#limit-for-user').show();
            $("#max_discount_div").show();
            $('.ql-editor').html('');
        });

        $("#discount_type").change(function() {
            if (this.value === 'amount') {
                $("#max_discount_div").hide();
            } else if (this.value === 'percent') {
                $("#max_discount_div").show();
            }
        });
    </script>
    <script>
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
                $('#user-limit').removeAttr('required');
            } else {
                $('#user-limit').prop('required', true);
                $('#limit-for-user').show();
            }
        }

        function generateCode() {
            let code = Math.random().toString(36).substring(2, 12);
            $('#code').val(code)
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

        function get_details(t) {
            let id = $(t).data('id')

            $.ajax({
                type: 'GET',
                url: '{{ route('admin.coupon.details') }}',
                data: {
                    id: id
                },
                beforeSend: function() {
                    $('#loading').show();
                },
                success: function(data) {
                    $('#loading').hide();
                    $('#quick-view').modal('show');
                    $('#quick-view-modal').empty().html(data.view);
                }
            });
        }
    </script>
@endpush
