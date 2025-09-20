<ul class="list-unstyled">
    @if(in_array('system_setup_app_settings_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/app-setting')?'active':''}}"><a href="{{route('admin.business-settings.app_setting')}}">{{\App\CentralLogics\translate('app_settings')}}</a></li>@endif
    @if(in_array('system_setup_clean_database_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/db*')?'active':''}}"><a href="{{route('admin.business-settings.db-index')}}">{{\App\CentralLogics\translate('clean_database')}}</a></li>@endif
    @if(in_array('system_setup_location_setup',$userPermissions))
    <li class="{{Request::is('admin/business-settings/location-setup')?'active':''}}"><a href="{{route('admin.business-settings.location-setup')}}">{{\App\CentralLogics\translate('location_setup')}}</a></li>@endif
</ul>
