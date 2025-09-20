@extends('layouts.admin.app')

@section('title', translate('branch_list'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/branch.png')}}" alt="">
                {{\App\CentralLogics\translate('branch_list')}}
            </h2>
        </div>

        <div class="card">
            <div class="px-20 py-3">
                <div class="row gy-2 align-items-center">
                    <div class="col-sm-4">
                        <h5 class="text-capitalize d-flex align-items-center gap-2 mb-0">
                            {{\App\CentralLogics\translate('branch_table')}}
                            <span class="badge badge-soft-dark rounded-50 fz-12">{{ $branches->total() }}</span>
                        </h5>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex flex-wrap justify-content-sm-end gap-2">
                             <form  action="{{url()->current()}}" method="GET">
                                <div class="input-group">
                                    <input id="datatableSearch_" type="search" name="search"
                                        class="form-control"
                                        placeholder="Search branch name" aria-label="Search"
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
            </div>

            <div class="table-responsive datatable-custom">
                <table id="columnSearchDatatable"
                        class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table"
                        data-hs-datatables-options='{
                            "order": [],
                            "orderCellsTop": true
                        }'>
                    <thead class="thead-light">
                    <tr>
                        <th>{{translate('SL')}}</th>
                        <th>{{translate('branch_name')}}</th>
                        <th>{{translate('branch_type')}}</th>
                        <th>{{translate('Contact_info')}}</th>
                        <th class="text-center">{{translate('action')}}</th>
                    </tr>

                    </thead>

                    <tbody>
                    @foreach($branches as $key=>$branch)
                        <tr>
                            <td>{{$branches->firstItem()+$key}}</td>
                            <td>
                                <div class="media gap-3 align-items-center">
                                    <div class="avatar">
                                        <img class="img-fit"
                                            onerror="this.src='{{asset('assets/admin/img/160x160/img2.jpg')}}'"
                                            src="{{$image_path . $branch['image']}}">
                                    </div>
                                    <div class="media-body">
                                        {{$branch['name']}}
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($branch['id']==1)
                                    <div class="text-capitalize">{{translate('main_branch')}}</div>
                                @else
                                    <div class="text-capitalize">{{translate('sub_branch')}}</div>
                                @endif
                            </td>
                            <td>
                                {{$branch['email']}}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a class="btn btn-outline-info square-btn"
                                        href="{{route('admin.branch.edit',[$branch['id']])}}"><i class="tio tio-edit"
                                         data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('edit')}}"></i></a>
                                    @if($branch['id']!=1)
                                        <a class="btn btn-outline-danger square-btn" href="javascript:"
                                            onclick="form_alert('branch-{{$branch['id']}}','{{translate('Want to delete this branch ?')}}')">
                                            <i class="tio tio-delete"
                                             data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('delete')}}"></i>
                                        </a>
                                    @endif
                                </div>
                                <form action="{{route('admin.branch.delete',[$branch['id']])}}"
                                        method="post" id="branch-{{$branch['id']}}">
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
                    {!! $branches->links() !!}
                </div>
            </div>
            @if(count($branches)==0)
                <div class="text-center p-4">
                    <img class="mb-3" src="{{asset('assets/admin')}}/svg/illustrations/sorry.svg" alt="Image Description" style="width: 7rem;">
                    <p class="mb-0">{{ translate('No data to show') }}</p>
                </div>
            @endif
        </div>
    </div>

@endsection

@push('script_2')
<script type="text/javascript">
$(document).ready(function(){
   var href = window.location.href
       newUrl = href.substring(0, href.indexOf('?'))
   window.history.replaceState({}, '', newUrl);
});
</script>
@endpush
