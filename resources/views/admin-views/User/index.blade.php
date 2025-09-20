@extends('layouts.admin.app')

@section('title', translate('User List'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/product.png')}}" alt="">
                {{\App\CentralLogics\translate('user_list')}}
            </h2>
            <span class="badge badge-soft-dark rounded-50 fs-14">{{$users->count()}}</span>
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
                                               placeholder="{{translate('Search by Product Name')}}" aria-label="Search"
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
                            @if(in_array('add_user_access',$userPermissions))
                            <div class="col-lg-8 col-sm-4 col-md-6 d-flex justify-content-sm-end">
                                <a href="{{route('admin.permission.user.create')}}" class="btn btn-primary">
                                    <i class="tio-add"></i>
                                    {{\App\CentralLogics\translate('add_new_user')}}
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
                                    <th>{{\App\CentralLogics\translate('user_name')}}</th>
                                    <th>{{\App\CentralLogics\translate('phone')}}</th>
                                    <th>{{\App\CentralLogics\translate('email')}}</th>
                                    <th>{{\App\CentralLogics\translate('roles')}}</th>
                                    <th>{{\App\CentralLogics\translate('Active')}}</th>
                                    <th class="text-center">{{\App\CentralLogics\translate('action')}}</th>
                                </tr>
                            </thead>

                            <tbody id="set-rows">
                            @foreach($users as $key=>$user)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        <span class="media gap-3 align-items-center">
                                            {{-- <div class="avatar rounded border">
                                                <img
                                                    src="{{asset('storage/app/public/product')}}/{{json_decode($product['image'],true)[0]}}"
                                                    class="img-fit rounded"
                                                    onerror="this.src='{{asset('assets/admin/img/160x160/img2.jpg')}}'">
                                            </div> --}}
                                             <a href="#" class="media-body text-dark">
                                               {{ $user->f_name.' '.$user->l_name }}
                                             </a>
                                        </span>
                                    </td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <div class="bootstrap-tagsinput">
                                            @forelse ($user->roles as $roles)
                                                <span class="tag label label-primary">
                                                    {{ $roles->name }}
                                                </span>
                                            @empty
                                                <p>No roles</p>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td>
                                        @if($user->is_active)
                                            <label class="switcher">
                                                <input type="checkbox" class="switcher_input" disabled checked>
                                                <span class="switcher_control"></span>
                                            </label>
                                        @else
                                            <label class="switcher">
                                                <input type="checkbox" class="switcher_input" disabled >
                                                <span class="switcher_control"></span>
                                            </label>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2 justify-content-center">

                                            @if (!in_array('RootUser', $user->roles->pluck('name')->toArray()))
                                                @if(in_array('edit_user_access',$userPermissions))
                                                <a class="btn btn-outline-primary square-btn"
                                                    href="{{route('admin.permission.user.edit',[$user->id])}}">
                                                    <i class="tio tio-edit" data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('edit')}}"></i>
                                                </a>
                                                @endif
                                                @if(in_array('delete_user_access',$userPermissions))
                                                <a class="btn btn-outline-danger square-btn" href="javascript:"
                                                    onclick="form_alert('User-{{$user->id}}','{{\App\CentralLogics\translate('Want to delete this item ?')}}')"><i class="tio tio-delete"
                                                     data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('delete')}}"></i></a>
                                                @endif
                                            @endif
                                        </div>
                                        <form action="{{route('admin.permission.user.destroy',[$user->id])}}"
                                                method="post" id="User-{{$user->id}}">
                                            @csrf @method('delete')
                                        </form>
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
                            {!! $users->links() !!}
                        </div>
                    </div>
                    @if($users->count()==0)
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
