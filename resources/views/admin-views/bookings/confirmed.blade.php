@extends('layouts.admin.app')

@section('title', translate('confirmed booking List'))

@push('css_or_js')
<style>
        .spinner_button.loading {
            background-color: #ccc;
            padding-right: 40px;
        }
        .spinner_button.loading:after {
            content: "";
            position: absolute;
            border-radius: 100%;
            right: 6px;
            top: 50%;
            width: 0px;
            height: 0px;
            margin-top: -2px;
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-left-color: #fff;
            border-top-color: #fff;
            animation: spin 0.6s infinite linear, grow 0.3s forwards ease-out;
        }
        @keyframes spin {
            to {
                transform: rotate(359deg);
            }
        }
        @keyframes grow {
            to {
                width: 14px;
                height: 14px;
                margin-top: -8px;
                right: 13px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/banner.png')}}" alt="">
                {{\App\CentralLogics\translate('confirmed_booking_list')}}
            </h2>
        </div>

        <!-- Card -->
        <div class="card">
            <div class="px-20 py-3">
                <div class="row gy-2 align-items-center">
                    <div class="col-sm-4">
                        <h5 class="text-capitalize d-flex align-items-center gap-2 mb-0">
                            {{\App\CentralLogics\translate('confirmed')}}
                            <span class="badge badge-soft-dark rounded-50 fz-12">{{ $bookings->count() }}</span>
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

                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive datatable-custom">
                <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                    <thead class="thead-light">
                        <tr>
                            <th>{{\App\CentralLogics\translate('ID')}}</th>
                            <th>{{\App\CentralLogics\translate('name')}}</th>
                            <th>{{\App\CentralLogics\translate('email')}}</th>
                            <th>{{\App\CentralLogics\translate('mobile')}}</th>
                            <th>{{\App\CentralLogics\translate('location')}}</th>
                            <th>{{\App\CentralLogics\translate('seats')}}</th>
                            <th>{{\App\CentralLogics\translate('Date')}}</th>
                            <th>{{\App\CentralLogics\translate('Time')}}</th>
                            <th>{{"Status"}}</th>
                            <th class="text-center">{{\App\CentralLogics\translate('action')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($bookings as $key=>$booking)
                        <tr>
                            <td>{{ $booking['bookingId'] }}</td>
                            <td>{{$booking['name'] }}</td>
                            <td>{{filter_var($booking['email_or_phone'],FILTER_VALIDATE_EMAIL) ? $booking['email_or_phone'] : '-' }}</td>
                            <td>{{!(filter_var($booking['email_or_phone'],FILTER_VALIDATE_EMAIL)) ? $booking['email_or_phone'] : '-' }}</td>
                            <td>{{$booking['location'] }}</td>
                            <td>{{$booking['seats'] }}</td>
                            <td>{{$booking['booking_date'] }}</td>
                            <td>{{ \Carbon\Carbon::createFromFormat('H:i:s', $booking['booking_time'])->format('h:i A') }}</td>
                            <td>
                                <button class="btn btn-success" disabled>{{\App\CentralLogics\translate('confirmed')}}</button>
                            </td>
                            <td>
                                <a  href="{{ route('admin.changeBookingStatus', ['id' => $booking->id, 'status' => '3']) }}"
                                    data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('move_to_cancelled_bookings')}}"
                                    class="btn btn-outline-danger spinner_button" onclick="setLoader(this,true)">
                                    <i class="tio tio-blocked action-icon"></i>{{\App\CentralLogics\translate('cancel')}}
                                </a>
                                <a  href="{{ route('admin.changeBookingStatus', ['id' => $booking->id, 'status' => '4']) }}"
                                    data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('move_to_closed_bookings')}}"
                                    class="btn btn-secondary" onclick="setLoader(this,true)">{{\App\CentralLogics\translate('closed')}}
                                </a>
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
            @if(count($bookings)==0)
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
    <script>
        function setLoader(ele, status, text = '', resetText = '') {
            const btn = $(ele);
            btn.toggleClass("disabled", status);
            btn.text(text);
            setTimeout(() => {
                btn.text(resetText);
            }, 2000);
            btn.toggleClass("loading", status)
        }
        </script>
        @if(Session::has('toastr'))
            <script>
                $(document).ready(function () {
                    toastr.{{ Session::get('toastr')['type'] }}('{{ Session::get('toastr')['message'] }}');
                });
            </script>
        @endif
@endpush
