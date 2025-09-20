@extends('layouts.admin.app')
@section('title', translate('bookings List'))
@push('css_or_js')

@endpush
@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{ asset('assets/admin/img/icons/banner.png') }}" alt="">
                {{ \App\CentralLogics\translate('bookings_list') }}
            </h2>
        </div>
        <!-- Card -->
        <div class="card">
            <div class="px-20 py-3">
                <div class="row gy-2 align-items-center">
                    <div class="col-sm-4">
                        <h5 class="text-capitalize d-flex align-items-center gap-2 mb-0">
                            {{\App\CentralLogics\translate('bookings')}}
                            <span class="badge badge-soft-dark rounded-50 fz-12">{{ $bookings->count() }}</span>
                        </h5>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex flex-wrap justify-content-sm-end gap-2">
                            <form action="{{ url()->current() }}" method="GET">
                                <div class="input-group">
                                    <input id="datatableSearch_" type="search" name="search" class="form-control"
                                        placeholder="{{ translate('Search by Title') }}" aria-label="Search"
                                        value="{{ $search }}"required autocomplete="off">
                                        <a href="{{ url()->current() }}"><button type="button"
                                            class="btn search-refresh"><i class="tio-refresh" title="Refresh"></i>
                                        </button></a>
                                    <div class="input-group-append">
                                        <button type="submit" id="search_submit"
                                            class="btn btn-primary">{{ \App\CentralLogics\translate('search') }}
                                        </button>

                                    </div>
                                </div>
                            </form>

                            @if (in_array('add_new_booking_access', $userPermissions))
                                <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary"><i
                                        class="tio-add"></i> {{ \App\CentralLogics\translate('add_new_booking') }}</a>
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
                            <th>{{ \App\CentralLogics\translate('ID') }}</th>
                            <th>{{ \App\CentralLogics\translate('name') }}</th>
                            <th>{{ \App\CentralLogics\translate('email') }}</th>
                            <th>{{ \App\CentralLogics\translate('mobile') }}</th>
                            <th>{{ \App\CentralLogics\translate('location') }}</th>
                            <th>{{ \App\CentralLogics\translate('seats') }}</th>
                            <th>{{ \App\CentralLogics\translate('Date') }}</th>
                            <th>{{ \App\CentralLogics\translate('Time') }}</th>
                            <th class="text-center">{{ \App\CentralLogics\translate('status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $key => $booking)
                            <tr>
                                <td>{{ $booking['bookingId'] }}</td>
                                <td>{{ $booking['name'] }}</td>
                                <td>{{ filter_var($booking['email_or_phone'], FILTER_VALIDATE_EMAIL) ? $booking['email_or_phone'] : '-' }}
                                </td>
                                <td>{{ !filter_var($booking['email_or_phone'], FILTER_VALIDATE_EMAIL) ? $booking['email_or_phone'] : '-' }}
                                </td>
                                <td>{{ $booking['location'] }}</td>
                                <td>{{ $booking['seats'] }}</td>
                                <td>{{ $booking['booking_date'] }}</td>
                                <td>{{ \Carbon\Carbon::createFromFormat('H:i:s', $booking['booking_time'])->format('h:i A') }}</td>
                                <td class="d-flex justify-content-center">
                                    @if($booking['status'] == '0')
                                        <button class="btn btn-warning" disabled>{{\App\CentralLogics\translate('pending')}} </button>
                                    @elseif($booking['status'] == '1')
                                        <button class="btn btn-success" disabled>{{\App\CentralLogics\translate('confirmed')}} </button>
                                    @elseif($booking['status'] == '2')
                                        <button class="btn btn-danger" disabled>{{\App\CentralLogics\translate('rejected')}} </button>
                                    @elseif($booking['status'] == '3')
                                        <button class="btn btn-danger" disabled>{{\App\CentralLogics\translate('cancelled')}} </button>
                                    @else
                                        <button class="btn btn-secondary" disabled>{{\App\CentralLogics\translate('closed')}} </button>
                                    @endif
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
                    {!! $bookings->links() !!}
                </div>
            </div>
            @if (count($bookings) == 0)
                <div class="text-center p-4">
                    <img class="mb-3" src="{{ asset('assets/admin') }}/svg/illustrations/sorry.svg"
                        alt="Image Description" style="width: 7rem;">
                    <p class="mb-0">{{ translate('No data to show') }}</p>
                </div>
            @endif
        </div>
        <!-- End Card -->
    </div>
@endsection

@push('script_2')
@if(Session::has('toastr'))
<script>
    $(document).ready(function () {
        console.log('toaster is');
        toastr.{{ Session::get('toastr')['type'] }}('{{ Session::get('toastr')['message'] }}');
    });
</script>
@endif
<script type="text/javascript">
$(document).ready(function(){
   var href = window.location.href,
       newUrl = href.substring(0, href.indexOf('?'))
   window.history.replaceState({}, '', newUrl);
});
</script>
@endpush
