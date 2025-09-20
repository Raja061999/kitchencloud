<ul class="list-unstyled">
    @if(in_array('pages_aboutus_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/about-us')?'active':''}}"><a href="{{route('admin.business-settings.about-us')}}">{{\App\CentralLogics\translate('about_us')}}</a></li>@endif
    @if(in_array('pages_termsandcondition_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/terms-and-conditions')?'active':''}}"><a href="{{route('admin.business-settings.terms-and-conditions')}}">{{\App\CentralLogics\translate('terms & condition')}}</a></li>@endif
    @if(in_array('pages_privacy_policy_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/privacy-policy')?'active':''}}"><a href="{{route('admin.business-settings.privacy-policy')}}">{{\App\CentralLogics\translate('privacy_policy')}}</a></li>@endif
    @if(in_array('pages_cancellation_policy',$userPermissions))
    <li class="{{Request::is('admin/business-settings/cancellation-page*')?'active':''}}" style="display:none"><a href="{{route('admin.business-settings.cancellation_page_index')}}">{{\App\CentralLogics\translate('cancellation_policy')}}</a></li>@endif
    @if(in_array('pages_refund_policy',$userPermissions))
    <li class="{{Request::is('admin/business-settings/refund-page*')?'active':''}}" style="display:none"><a href="{{route('admin.business-settings.refund_page_index')}}">{{\App\CentralLogics\translate('refund_policy')}}</a></li>@endif
    @if(in_array('pages_return_policy',$userPermissions))
    <li class="{{Request::is('admin/business-settings/return-page*')?'active':''}}" style="display:none"><a href="{{route('admin.business-settings.return_page_index')}}">{{\App\CentralLogics\translate('return_policy')}}</a></li>@endif
    @if(in_array('change_copy_rights',$userPermissions))
    <li class="{{Request::is('admin/business-settings/copy-rights*')?'active':''}}"><a href="{{route('admin.business-settings.copy_rights_page_index')}}">{{\App\CentralLogics\translate('copy_rights')}}</a></li>@endif
</ul>

