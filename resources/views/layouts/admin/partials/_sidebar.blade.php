<div id="sidebarMain" class="d-none">
    <aside
        class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl navbar-bordered  ">
        <div class="navbar-vertical-container text-capitalize">
            <div class="navbar-vertical-footer-offset">
                <div class="d-flex align-items-center gap-3 py-2 px-3 justify-content-between">
                    <!-- Logo -->
                    @if(in_array('Dashboard_page_access',$userPermissions))
                    @php($restaurant_logo=\App\Model\BusinessSetting::where(['key'=>'logo'])->first()->value)
                    <a class="navbar-brand w-75" href="{{route('admin.dashboard')}}" aria-label="Front">
                        <img class="navbar-brand-logo"
                             onerror="this.src='{{asset('assets/admin/img/160x160/img2.jpg')}}'"
                             src="{{asset('storage/app/public/ecommerce/'.$restaurant_logo)}}"
                             alt="Logo">
                        <img class="navbar-brand-logo-mini"
                             onerror="this.src='{{asset('assets/admin/img/160x160/img2.jpg')}}'"
                             src="{{asset('storage/app/public/ecommerce/'.$restaurant_logo)}}" alt="Logo">
                    </a>
                    @endif

                    <!-- End Logo -->

                    <!-- Navbar Vertical Toggle -->
                    <button type="button" class="js-navbar-vertical-aside-toggle-invoker close mt-1">
                        <i class="tio-first-page navbar-vertical-aside-toggle-short-align" title="Collapse"></i>
                        <i class="tio-last-page navbar-vertical-aside-toggle-full-align"
                            title="Expand"></i>
                    </button>
                    <!-- End Navbar Vertical Toggle -->

                </div>

                <!-- Content -->
                <div class="navbar-vertical-content">
                    <div class="sidebar--search-form py-3">
                        <div class="search--form-group">
                            <button type="button" class="btn"><i class="tio-search"></i></button>
                            <input type="text" class="js-form-search form-control form--control" id="search-bar-input" placeholder="Search Menu...">
                        </div>
                    </div>

                    <ul class="navbar-nav navbar-nav-lg nav-tabs">
                        @if(in_array('Dashboard_page_access',$userPermissions))
                        <!-- Dashboards -->
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin')?'show':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.dashboard')}}">
                                <i class="tio-home-vs-1-outlined nav-icon"  data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('Dashboard')}}"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('dashboard')}}
                                </span>
                            </a>
                        </li>
                        @endif
                        <!-- End Dashboards -->

                        <!-- POS Section -->
                        <li class="nav-item">
                            <small class="nav-subtitle">{{\App\CentralLogics\translate('pos')}} {{\App\CentralLogics\translate('management')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/pos*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-shopping nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('POS')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/pos*')?'block':'none'}}">
                                <li class="nav-item {{Request::is('admin/pos')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.pos.index')}}"
                                       title="{{\App\CentralLogics\translate('pos')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span
                                            class="text-truncate">{{\App\CentralLogics\translate('pos')}}</span>
                                    </a>
                                </li>
                                <li class="nav-item {{Request::is('admin/pos/orders')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.pos.orders')}}" title="{{\App\CentralLogics\translate('orders')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('orders')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{\App\Model\Order::Pos()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- End POS -->

                        <!-- Gallery Section -->
                        @if(in_array('gallery_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle">{{\App\CentralLogics\translate(' Gallery Management')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>

                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/gallery*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-photo-landscape nav-icon"      data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('Gallery')}}"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('Gallery')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub" style="display: {{Request::is('admin/gallery*')?'block':'none'}}">
                                @if(in_array('all_gallery_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/gallery/index')?'active':''}}" style="display:none">
                                    <a class="nav-link " href="{{route('admin.gallery.index')}}" title="{{translate('add new category')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('sub_category')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('add_events_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/gallery/add-gallery')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.gallery.add-gallery')}}" title="{{translate('add new gallery')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">Gallery Setup</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        <!-- End Gallery -->

                        @if(in_array('Order_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle">{{\App\CentralLogics\translate('order')}} {{\App\CentralLogics\translate('management')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>

                        <!-- Pages -->
                        @if(in_array('create_orders_management_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/orders*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-shopping-cart nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('order')}}
                                </span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/order*')?'block':'none'}}">
                                @if(in_array('all_order_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/all')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.orders.list',['all'])}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('all')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{\App\Model\Order::notPos()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('order_pending_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/pending')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.orders.list',['pending'])}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('pending')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{\App\Model\Order::where(['order_status'=>'pending'])->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('order_confirmed_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/confirmed')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.orders.list',['confirmed'])}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('confirmed')}}
                                                <span class="badge badge-soft-success badge-pill ml-1">
                                                {{\App\Model\Order::where(['order_status'=>'confirmed'])->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('order_processing_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/processing')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.orders.list',['processing'])}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('processing')}}
                                                <span class="badge badge-soft-warning badge-pill ml-1">
                                                {{\App\Model\Order::where(['order_status'=>'processing'])->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('order_orderfordelivery_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/out_for_delivery')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.orders.list',['out_for_delivery'])}}"
                                       title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('out_for_delivery')}}
                                                <span class="badge badge-soft-warning badge-pill ml-1">
                                                {{\App\Model\Order::where(['order_status'=>'out_for_delivery'])->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('order_delivered_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/delivered')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.orders.list',['delivered'])}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('delivered')}}
                                                <span class="badge badge-soft-success badge-pill ml-1">
                                                {{\App\Model\Order::notPos()->where(['order_status'=>'delivered'])->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('order_returned_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/returned')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.orders.list',['returned'])}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('returned')}}
                                                <span class="badge badge-soft-danger badge-pill ml-1">
                                                {{\App\Model\Order::where(['order_status'=>'returned'])->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('order_failed_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/failed')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.orders.list',['failed'])}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('failed')}}
                                            <span class="badge badge-soft-danger badge-pill ml-1">
                                                {{\App\Model\Order::where(['order_status'=>'failed'])->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('order_cancelled_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/orders/list/canceled')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.orders.list',['canceled'])}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('canceled')}}
                                                <span class="badge badge-soft-dark badge-pill ml-1">
                                                {{\App\Model\Order::where(['order_status'=>'canceled'])->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        @endif
                        <!-- End Pages -->

                        {{-- bookings --}}
                        @if(in_array('booking_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle">{{\App\CentralLogics\translate('booking')}} {{\App\CentralLogics\translate('management')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>

                        <!-- Pages -->
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/bookings*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-shopping-cart nav-icon"  data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('bookings')}}"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('bookings')}}
                                </span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/bookings*')?'block':'none'}}">
                                @if(in_array('all_booking_page_access',$userPermissions))
                                <li class="nav-item {{(Request::is('admin/bookings') || Request::is('admin/booking/edit*'))?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.bookings.index')}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('all')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{ \App\Model\Booking::where('status', '!=', '5')->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('incomplete_booking_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/bookings/incomplete*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.bookings.incomplete')}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('incomplete')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{\App\Model\Booking::incomplete()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('pending_booking_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/bookings/pending*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.bookings.pending')}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('pending')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{\App\Model\Booking::pendings()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('confirmed_booking_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/bookings/confirmed*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.bookings.confirmed')}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('confirmed')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{\App\Model\Booking::confirmed()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('reschedule_booking_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/bookings/reschedule*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.bookings.reschedule')}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('reschedule')}}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{\App\Model\Booking::reschedule()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('rejected_booking_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/bookings/rejected*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.bookings.rejected')}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('rejected')}}
                                            <span class="badge badge-soft-dark badge-pill ml-1">
                                                {{\App\Model\Booking::rejected()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('cancelled_booking_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/bookings/cancelled*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.bookings.cancelled')}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('cancelled')}}
                                            <span class="badge badge-soft-dark badge-pill ml-1">
                                                {{\App\Model\Booking::cancelled()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('closed_booking_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/bookings/closed*')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.bookings.closed')}}" title="">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">
                                            {{\App\CentralLogics\translate('closed')}}
                                            <span class="badge badge-soft-dark badge-pill ml-1">
                                                {{\App\Model\Booking::closed()->count()}}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        {{-- end bookings --}}



                         {{-- Feedbacks --}}
                         @if(in_array('feedback_management_access',$userPermissions))
                         <li class="nav-item">
                             <small class="nav-subtitle">{{\App\CentralLogics\translate('feedback')}} {{\App\CentralLogics\translate('management')}}</small>
                             <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                         </li>

                         <!-- Pages -->
                         <li class="navbar-vertical-aside-has-menu {{Request::is('admin/feedback*')?'active':''}}">
                             <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                 <i class="tio-twitch nav-icon" data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('feedbacks')}}"></i>
                                 <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                     {{\App\CentralLogics\translate('feedbacks')}}
                                 </span>
                             </a>
                             <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                 style="display: {{Request::is('admin/feedback*')?'block':'none'}}">
                                @if(in_array('contact_feedback_list_access',$userPermissions))
                                 <li class="nav-item {{Request::is('admin/feedback/index')?'active':''}}">
                                     <a class="nav-link" href="{{route('admin.feedback.index')}}" title="">
                                         <span class="tio-circle nav-indicator-icon"></span>
                                         <span class="text-truncate">
                                             Contact Feedback
                                             <!-- <span class="badge badge-soft-info badge-pill ml-1">

                                             </span> -->
                                         </span>
                                     </a>
                                 </li>
                                 @endif
                                 @if(in_array('customer_feedback_list_access',$userPermissions))
                                 <li class="nav-item {{Request::is('admin/feedback/sub-index')?'active':''}}">
                                     <a class="nav-link" href="{{route('admin.feedback.sub-index')}}" title="">
                                         <span class="tio-circle nav-indicator-icon"></span>
                                         <span class="text-truncate">
                                             Customer Feedback
                                             <!-- <span class="badge badge-soft-info badge-pill ml-1">

                                             </span> -->
                                         </span>
                                     </a>
                                 </li>
                                 @endif

                                </ul>
                         </li>
                         @endif
                         {{-- end bookings --}}

                        @if(in_array('product_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle">{{\App\CentralLogics\translate('product')}} {{\App\CentralLogics\translate('management')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>

                        <!-- Pages -->
                        @if(in_array('create_product_category_subcategory_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/category*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-category nav-icon" data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('Category')}}"></i>
                                <span
                                    class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('category')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/category*')?'block':'none'}}">
                                @if(in_array('product_create_category_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/category/add')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.category.add')}}"
                                       title="{{translate('add new category')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('category')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('product_create_subcategory_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/category/add-sub-category')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.category.add-sub-category')}}"
                                       title="{{translate('add new sub category')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('sub_category')}}</span>
                                    </a>
                                </li>
                                @endif

                            </ul>
                        </li>
                        @endif
                        @endif
                        <!-- End Pages -->

                        <!-- Pages -->
                        @if(in_array('product_attribute_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/attribute*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.attribute.add-new')}}">
                                <i class="tio-apps nav-icon"  data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('attribute')}}"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('attribute')}}
                                </span>
                            </a>
                        </li>
                        @endif
                        <!-- End Pages -->

                        <!-- Pages -->
                        @if(in_array('product_create_product_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/product*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:"
                            >
                                <i class="tio-premium-outlined nav-icon" data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('product')}}" ></i>
                                <span
                                    class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('product')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/product*')?'block':'none'}}">
                                @if(in_array('add_new_product_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/product/add-new')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.product.add-new')}}"
                                       title="{{translate('add new product')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span
                                            class="text-truncate">{{\App\CentralLogics\translate('add')}} {{\App\CentralLogics\translate('new')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('product_list_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/product/list')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.product.list')}}" title="{{translate('product list')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('list')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('product_bulk_import_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/product/bulk-import')?'active':''}}" style="display:none">
                                    <a class="nav-link " href="{{route('admin.product.bulk-import')}}" title="{{translate('bulk import')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('bulk_import')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('product_bulk_export_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/product/bulk-export')?'active':''}}" style="display:none">
                                    <a class="nav-link " href="{{route('admin.product.bulk-export')}}" title="{{translate('bulk export')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('bulk_export')}}</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        <!-- End Pages -->

                        {{-- @if(in_array('promotion_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle"
                                   title="{{translate('Promotion Management')}}">{{\App\CentralLogics\translate('Promotion Management')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>
 --}}
                        <!-- Pages -->
                        {{-- @if(in_array('promotion_create_banner_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/banner*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:"
                            >
                                <i class="tio-image nav-icon"></i>
                                <span
                                    class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('banner')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/banner*')?'block':'none'}}">
                                @if(in_array('add_new_promotion_banner_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/banner/add-new')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.banner.add-new')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span
                                            class="text-truncate">{{\App\CentralLogics\translate('add')}} {{\App\CentralLogics\translate('new')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('view_promotion_banner_table_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/banner/list')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.banner.list')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('list')}}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif
                        @endif
                        @endif --}}
                        <!-- End Pages -->

                        <!-- Pages -->
                        @if(in_array('promotion_coupon_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/coupon*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.coupon.add-new')}}"
                            >
                                <i class="tio-gift nav-icon"></i>
                                <span
                                    class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('coupon')}}</span>
                            </a>
                        </li>
                        @endif
                        <!-- End Pages -->

                        <!-- Pages -->
                        {{-- @if(in_array('promotion_send_notification_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/notification*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.notification.add-new')}}"
                            >
                                <i class="tio-notifications nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('send')}} {{\App\CentralLogics\translate('notification')}}
                                </span>
                            </a>
                        </li>
                        @endif  --}}
                        <!-- End Pages -->

                        {{-- @if(in_array('support_and_help_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle"
                                   title="{{translate('Support & Help Section')}}">{{\App\CentralLogics\translate('Support & Help Section')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>


                        <!-- Pages -->
                        @if(in_array('help_message_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/message*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.message.list')}}"
                            >
                                <i class="tio-messages nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('messages')}}
                                </span>
                            </a>
                        </li>
                        @endif
                        @endif --}}
                        <!-- End Pages -->
                        {{-- @if(in_array('report_and_analytics_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle"
                                   title="{{translate('report_and_analytics')}}">{{\App\CentralLogics\translate('report_and_analytics')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>
                        @if(in_array('earning_report_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/report/earning')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.report.earning')}}">
                                <i class="tio-chart-pie-1 nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('earning_report')}}
                                </span>
                            </a>
                        </li>
                        @endif
                        @if(in_array('order_report_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/report/order')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.report.order')}}">
                                <i class="tio-chart-bar-2 nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('order_report')}}
                                </span>
                            </a>
                        </li>
                        @endif
                        @if(in_array('Deliveryman_report_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/report/driver-report')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.report.driver-report')}}">
                                <i class="tio-chart-pie-2 nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('deliveryman_report')}}
                                </span>
                            </a>
                        </li>
                        @endif
                        @if(in_array('product_report_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/report/product-report')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.report.product-report')}}">
                                <i class="tio-chart-bar-1 nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('product_report')}}
                                </span>
                            </a>
                        </li>
                        @endif
                        @if(in_array('sales_report_page_access',$userPermissions))

                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/report/sale-report')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.report.sale-report')}}">
                                <i class="tio-chart-bar-4 nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('sale_report')}}
                                </span>
                            </a>
                        </li>
                        @endif
                        @endif--}}
                        @if(in_array('user_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle" title="{{translate('User Management')}}">{{\App\CentralLogics\translate('user_management')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>

                        <!-- Pages -->
                        @if(in_array('user_create_user_permission_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/permissions*') ? 'active' : ''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-group-senior nav-icon" data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('Users')}}"></i>
                                <span
                                    class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('user_management')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/permissions*')?'block':'none'}}">

                        @if(in_array('user_list_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/permissions/user*')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.permission.user.index')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{\App\CentralLogics\translate('Users')}}</span>
                                </a>
                            </li>
                            @endif
                            @if(in_array('roles_list_page_access',$userPermissions))
                            <li class="nav-item {{Request::is('admin/permissions/role*')?'active':''}}">
                                <a class="nav-link " href="{{route('admin.permission.role.index')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{\App\CentralLogics\translate('Roles')}}</span>
                                </a>
                            </li>
                            @endif
                            @if(in_array('permission_list_page_access',$userPermissions))
                            <li class="nav-item {{Request::is('admin/permissions/permission*')?'active':''}}">
                                <a class="nav-link " href="{{route('admin.permission.permission.index')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{\App\CentralLogics\translate('Permission')}}</span>
                                </a>
                            </li>
                            @endif

                            </ul>
                        </li>
                        @endif
                        @endif
                        {{-- @if(in_array('customer_list_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/customer/list') || Request::is('admin/customer/view*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.customer.list')}}"
                            >
                                <i class="tio-user nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('customer')}} {{\App\CentralLogics\translate('list')}}
                                </span>
                            </a>
                        </li>
                        @endif --}}
                        {{-- @if(in_array('subscribed_email_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/customer/subscribed-email*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.customer.subscribed_emails')}}">
                                <i class="tio-email-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('Subscribed Emails')}}
                                </span>
                            </a>
                        </li>
                        @endif --}}

                        <!-- Pages -->
                        {{-- @if(in_array('product_review_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/reviews*')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.reviews.list')}}"
                            >
                                <i class="tio-star nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('product')}} {{\App\CentralLogics\translate('reviews')}}
                                </span>
                            </a>
                        </li>
                        @endif --}}
                        <!-- End Pages -->
                        @if(in_array('create_deliveryman_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/delivery-man*') ?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-user-big-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('deliveryman')}}
                                </span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/delivery-man*') ?'block':'none'}}">
                                @if(in_array('register_deliveryman_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/delivery-man/add')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.delivery-man.add')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('register')}}</span>
                                    </a>
                                </li>
                                @endif
                                 @if(in_array('view_deliveryman_list_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/delivery-man/list')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.delivery-man.list')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('list')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('new_joining_request_page_access',$userPermissions))
                                <li class="nav-item  {{Request::is('admin/delivery-man/pending/list') || Request::is('admin/delivery-man/denied/list')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.delivery-man.pending')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('New Joining Request')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('deliveryman_reviews_list_page_access',$userPermissions))
                                <li class="nav-item  {{Request::is('admin/delivery-man/reviews/list')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.delivery-man.reviews.list')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('reviews')}}</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        <!-- End Pages -->
                        @if(in_array('system_settings_management_access',$userPermissions))
                        <li class="nav-item">
                            <small class="nav-subtitle" title="{{translate('Business Section')}}">{{\App\CentralLogics\translate('system_settings')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>
                        {{-- @if(in_array('create_business_setup_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/business-settings/ecom-setup') || Request::is('admin/business-settings/otp-setup') || Request::is('admin/business-settings/cookies-setup') || Request::is('admin/business-settings/delivery-fee-setup')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.business-settings.ecom-setup')}}"
                            >
                                <i class="tio-settings nav-icon"></i>
                                <span
                                    class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('business_Setup')}}</span>
                            </a>
                        </li> --}}
                        @endif
                        @if(in_array('create_branch_setup_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/branch*') ?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-shop nav-icon" data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('branch')}}"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{\App\CentralLogics\translate('branch_setup')}}
                                </span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/branch*') ?'block':'none'}}">
                                @if(in_array('add_new_branch_setup_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/branch/add-new')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.branch.add-new')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('add_new')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('branch_setup_list_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/branch/list')?'active':''}}">
                                    <a class="nav-link " href="{{route('admin.branch.list')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('list')}}</span>
                                    </a>
                                </li>
                                @endif

                            </ul>
                        </li>
                        {{-- @endif --}}
                        @endif

                        {{-- 3rd Party --}}
                        {{-- @if(in_array('3rd_party_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/business-settings/sms-module') || Request::is('admin/business-settings/mail-config') || Request::is('admin/business-settings/payment-method') || Request::is('admin/business-settings/recaptcha')  ||
                                Request::is('admin/business-settings/map-api-settings') || Request::is('admin/business-settings/fcm-index') || Request::is('admin/business-settings/firebase-message-config') ||
                                Request::is('admin/business-settings/social-media-login') ||  Request::is('admin/business-settings/social-media-chat') ?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.business-settings.sms-module')}}"
                            >
                                <span class="tio-settings-outlined nav-icon"></span>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('3rd_Party')}}</span>
                            </a>
                        </li>
                        @endif --}}

                        {{-- Pages & Media --}}
                        @if(in_array('create_page_media_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/business-settings/social-media') || Request::is('admin/business-settings/return-page') || Request::is('admin/business-settings/about-us') || Request::is('admin/business-settings/privacy-policy') || Request::is('admin/business-settings/terms-and-conditions') ||
                            Request::is('admin/business-settings/ifcellation-page') || Request::is('admin/business-settings/refund-page') ?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:">
                                <i class="tio-pages nav-icon" data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('pages')}}"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('Pages_&_Media')}}</span>
                            </a>
                            <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                                style="display: {{Request::is('admin/business-settings/social-media') || Request::is('admin/business-settings/return-page') || Request::is('admin/business-settings/about-us') || Request::is('admin/business-settings/privacy-policy') || Request::is('admin/business-settings/terms-and-conditions') ||
                                    Request::is('admin/business-settings/ifcellation-page') || Request::is('admin/business-settings/refund-page')?'block':'none'}}">
                                @if(in_array('page_media_add_pages_page_access',$userPermissions))
                                <li class="navbar-vertical-aside-has-menu {{Request::is('admin/business-settings/return-page') || Request::is('admin/business-settings/about-us') || Request::is('admin/business-settings/privacy-policy') || Request::is('admin/business-settings/terms-and-conditions') ||
                                     Request::is('admin/business-settings/ifcellation-page') || Request::is('admin/business-settings/refund-page')?'active':''}}">
                                    <a class="nav-link" href="{{route('admin.business-settings.about-us')}}"
                                       title="{{\App\CentralLogics\translate('pages')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('pages')}}</span>
                                    </a>
                                </li>
                                @endif
                                @if(in_array('pages_media_social_media_page_access',$userPermissions))
                                <li class="nav-item {{Request::is('admin/business-settings/social-media')?'active':''}}">
                                    <a class="nav-link "
                                       href="{{route('admin.business-settings.social-media')}}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate">{{\App\CentralLogics\translate('Social Media')}}</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif
                        @endif

                        {{-- System Setup --}}
                        {{-- @if(in_array('system_setup_page_access',$userPermissions))
                        <li class="navbar-vertical-aside-has-menu {{Request::is('admin/business-settings/app-setting') || Request::is('admin/business-settings/db-index') || Request::is('admin/business-settings/location-setup')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('admin.business-settings.app_setting')}}"
                            >
                                <i class="tio-labels nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{\App\CentralLogics\translate('system_setup')}}</span>
                            </a>
                        </li>
                        @endif --}}


                        <!-- End Pages -->


                        <li class="nav-item" style="padding-top: 100px">
                            <div class="nav-divider"></div>
                        </li>
                    </ul>
                </div>
                <!-- End Content -->
            </div>
        </div>
    </aside>
</div>

<div id="sidebarCompact" class="d-none">

</div>


{{--<script>
    $(document).ready(function () {
        $('.navbar-vertical-content').animate({
            scrollTop: $('#scroll-here').offset().top
        }, 'slow');
    });
</script>--}}

@push('script_2')
    <script>
        $(window).on('load' , function() {
            if($(".navbar-vertical-content li.active").length) {
                $('.navbar-vertical-content').animate({
                    scrollTop: $(".navbar-vertical-content li.active").offset().top - 150
                }, 10);
            }
        });

        //Sidebar Menu Search
        var $rows = $('.navbar-vertical-content .navbar-nav > li');
        $('#search-bar-input').keyup(function() {
            var val = $.trim($(this).val()).replace(/ +/g, ' ').toLowerCase();

            $rows.show().filter(function() {
                var text = $(this).text().replace(/\s+/g, ' ').toLowerCase();
                return !~text.indexOf(val);
            }).hide();
        });


    </script>
@endpush
