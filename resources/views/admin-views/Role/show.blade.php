@extends('layouts.admin.app')

@section('title', translate('Show Role'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/product.png')}}" alt="">
                {{\App\CentralLogics\translate('show_role')}}
            </h2>
            <span class="badge badge-soft-dark rounded-50 fs-14">{{$roles->count()}}</span>
        </div>

        <div class="row">
            <div class="col-12">
                <!-- Card -->
                <div class="card">

                    <!-- Table -->
                    <div class="table-responsive datatable-custom">
                        <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{\App\CentralLogics\translate('SL')}}</th>
                                    <th>{{\App\CentralLogics\translate('role_name')}}</th>
                                    <th>{{\App\CentralLogics\translate('permissions')}}</th>
                                </tr>
                            </thead>

                            <tbody id="set-rows">
                            @foreach($roles as $key=>$role)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        <span class="media gap-3 align-items-center">
                                             <a href="#" class="media-body text-dark">
                                               {{ $role->name }}
                                             </a>
                                        </span>
                                    </td>
                                    <td>
                                        <select name="permissions[]"
                                                class="form-control js-select2-custom"
                                                multiple="multiple">
                                            @foreach($role->permissions as $permission)
                                                <option selected  value="{{$permission->id}}">{{$permission->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- End Table -->

                    <!-- Pagination -->
                    <div class="table-responsive mt-4 px-3">
                        <div class="d-flex justify-content-end">
                            {!! $roles->links() !!}
                        </div>
                    </div>
                    @if($roles->count()==0)
                        <div class="text-center p-4">
                            <img class="mb-3" src="{{asset('assets/admin')}}/svg/illustrations/sorry.svg" alt="Image Description" style="width: 7rem;">
                            <p class="mb-0">{{ translate('No data to show') }}</p>
                        </div>
                    @endif
                </div>
                <!-- End Card -->
            </div>
        </div>
    </div>

@endsection

@push('script_2')
    <script>
        $('#search-form').on('submit', function () {
            var formData = new FormData(this);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.post({
                url: '{{route('admin.product.search')}}',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function () {
                    $('#loading').show();
                },
                success: function (data) {
                    $('#set-rows').html(data.view);
                    $('.page-area').hide();
                },
                complete: function () {
                    $('#loading').hide();
                },
            });
        });
    </script>
@endpush
