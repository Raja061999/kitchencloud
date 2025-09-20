@extends('layouts.admin.app')

@section('title', translate('Permission List'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/product.png')}}" alt="">
                {{\App\CentralLogics\translate('permission_list')}}
            </h2>
            <span class="badge badge-soft-dark rounded-50 fs-14">{{$permissions->count()}}</span>
        </div>

        <div class="row">
            <div class="col-12">
                <!-- Card -->
                <div class="card">
                    <div class="px-20 py-3">
                        <div class="row gy-2 align-items-center">
                            <div class="col-lg-4 col-sm-8 col-md-6">
                                <form action="{{url()->current()}}" method="GET">
                                    <div class="input-group">
                                        <input id="datatableSearch_" type="search" name="search"
                                               class="form-control"
                                               placeholder="{{translate('Search by Role Name')}}" aria-label="Search"
                                               value="" required autocomplete="off">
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
                            @if(in_array('add_permission_access',$userPermissions))
                            <div class="col-lg-8 col-sm-4 col-md-6 d-flex justify-content-sm-end">
                                <a href="{{route('admin.permission.permission.create')}}" class="btn btn-primary">
                                    <i class="tio-add"></i>
                                    {{\App\CentralLogics\translate('add_new_Permission')}}
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive datatable-custom">
                        <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{\App\CentralLogics\translate('SL')}}</th>
                                    <th>{{\App\CentralLogics\translate('permissions')}}</th>
                                    {{-- <th class="text-center">{{\App\CentralLogics\translate('action')}}</th> --}}
                                </tr>
                            </thead>

                            <tbody id="set-rows">
                            @foreach($permissions as $key=>$permission)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{ $permission->name }}</td>
                                    {{-- <td>
                                        <div class="d-flex gap-2 justify-content-center">
                                            @if(in_array('edit_permission_access',$userPermissions))
                                            <a class="btn btn-outline-primary square-btn"
                                                href="{{route('admin.permission.permission.edit',[$permission])}}">
                                                <i class="tio tio-edit"></i>
                                            </a>
                                            @endif
                                            @if(in_array('delete_permission_access',$userPermissions))
                                            <a class="btn btn-outline-danger square-btn" href="javascript:"
                                                onclick="form_alert('User-{{$permission->id}}','{{\App\CentralLogics\translate('Want to delete this item ?')}}')"><i class="tio tio-delete"></i></a>
                                            @endif
                                        </div>
                                        <form action="{{route('admin.permission.permission.destroy',[$permission->id])}}"
                                                method="post" id="User-{{$permission->id}}">
                                            @csrf @method('delete')
                                        </form>
                                    </td> --}}
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- End Table -->

                    <!-- Pagination -->
                    <div class="table-responsive mt-4 px-3">
                        <div class="d-flex justify-content-end">
                            {!! $permissions->links() !!}
                        </div>
                    </div>
                    @if($permissions->count()==0)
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
         $(document).ready(function(){
            var href=window.location.href;
            var newUrl=href.substring(0,href.indexOf('?'));
            window.history.replaceState({},"",newUrl);
        })
    </script>
@endpush
