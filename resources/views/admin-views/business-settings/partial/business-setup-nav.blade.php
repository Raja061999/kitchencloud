<ul class="list-unstyled">
    @if(in_array('create_business_setup_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/ecom-setup')?'active':''}}"><a href="{{route('admin.business-settings.ecom-setup')}}">{{\App\CentralLogics\translate('business_setup')}}</a></li>
    @endif
    @if(in_array('business_setup_delivery_fee_setup_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/delivery-fee-setup')?'active':''}}"><a href="{{route('admin.business-settings.delivery-fee-setup')}}">{{\App\CentralLogics\translate('delivery_fee_setup')}}</a></li>@endif
    @if(in_array('business_setup_otp_and_login_setup_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/otp-setup')?'active':''}}"><a href="{{route('admin.business-settings.otp-setup')}}">{{\App\CentralLogics\translate('OTP_and_login_setup')}}</a></li>
    @endif
    @if(in_array('business_setup_cookies_setup_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/cookies-setup')?'active':''}}"><a href="{{route('admin.business-settings.cookies-setup')}}">{{\App\CentralLogics\translate('cookies_setup')}}</a></li>
    @endif
</ul>
