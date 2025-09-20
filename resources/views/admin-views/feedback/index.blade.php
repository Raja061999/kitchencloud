@extends('layouts.admin.app')

@section('title', translate('feedback List'))

@push('css_or_js')

@endpush

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/banner.png')}}" alt="">
                {{\App\CentralLogics\translate('feedback_list')}}
            </h2>
        </div>

        <!-- Card -->
        <div class="card">
            <div class="px-20 py-3">
                <div class="row gy-2 align-items-center">
                    <div class="col-sm-4">
                        <h5 class="text-capitalize d-flex align-items-center gap-2 mb-0">
                            {{\App\CentralLogics\translate('contact_feedback_table')}}
                            <span class="badge badge-soft-dark rounded-50 fz-12">{{ $feedback->count() }}</span>
                        </h5>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex flex-wrap justify-content-sm-end gap-2">
                            <form  action="{{url()->current()}}" method="GET">
                                <div class="input-group">
                                    <input id="datatableSearch_" type="search" name="search"
                                        class="form-control"
                                        placeholder="{{translate('Search by Title')}}" aria-label="Search"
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
                            @if(in_array('add_new_contact_access',$userPermissions))
                            <a href="{{route('admin.feedback.create')}}" class="btn btn-primary"><i
                                class="tio-add"></i> {{\App\CentralLogics\translate('add_new_feedback')}}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive datatable-custom">
                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                    <thead class="thead-light">
                        <tr>
                            <th>{{\App\CentralLogics\translate('SL')}}</th>
                            <th>{{\App\CentralLogics\translate('name')}}</th>
                            <th>{{\App\CentralLogics\translate('email')}}</th>
                            <th>{{\App\CentralLogics\translate('message')}}</th>
                            <th>{{\App\CentralLogics\translate('type')}}</th>
                            <th class="text-center">{{\App\CentralLogics\translate('action')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($feedback as $key=>$feedbacks)
                        <tr>
                            <td>{{$loop->iteration }}</td>
                            <td>{{$feedbacks['name'] }}</td>
                            <td>{{$feedbacks['email'] }}</td>
                            <td>{{$feedbacks['message'] }}</td>
                            <td>{{$feedbacks['type'] }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a class="btn btn-outline-info square-btn"
                                        href="{{route('admin.feedback.edit',[$feedbacks['id']])}}"><i class="tio tio-edit"
                                        data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('edit')}}"></i></a>
                                    <a class="btn btn-outline-danger square-btn" href="javascript:"
                                        onclick="form_alert('feedbacks-{{$feedbacks['id']}}','{{\App\CentralLogics\translate('Want to delete this feedbacks ?')}}')"><i class="tio tio-delete"
                                        data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('delete')}}"></i></a>
                                </div>
                                <form action="{{route('admin.feedback.destroy',[$feedbacks['id']])}}"
                                        method="post" id="feedbacks-{{$feedbacks['id']}}">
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
                    {!! $feedback->links() !!}
                </div>
            </div>
            @if(count($feedback)==0)
                <div class="text-center p-4">
                    <img class="mb-3" src="{{asset('assets/admin')}}/svg/illustrations/sorry.svg" alt="Image Description" style="width: 7rem;">
                    <p class="mb-0">{{ translate('No data to show') }}</p>
                </div>
            @endif
        </div>
        <!-- End Card -->
    </div>

@endsection

@push('script_2')
<script type="text/javascript">
$(document).ready(function(){
   var href = window.location.href,
       newUrl = href.substring(0, href.indexOf('?'))
   window.history.replaceState({}, '', newUrl);
});
</script>
@endpush
