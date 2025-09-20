<ul class="list-unstyled">
    @if(in_array('3rd_party_page_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/sms-module')?'active':''}}"><a href="{{route('admin.business-settings.sms-module')}}">{{\App\CentralLogics\translate('SMS_Module')}}</a></li>@endif
    @if(in_array('3rd_party_mail_config_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/mail-config')?'active':''}}"><a href="{{route('admin.business-settings.mail-config')}}">{{\App\CentralLogics\translate('Mail_Config')}}</a></li>
    @endif
    @if(in_array('3rd_party_payment_method_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/payment-method')?'active':''}}"><a href="{{route('admin.business-settings.payment-method')}}">{{\App\CentralLogics\translate('Payment_Methods')}}</a></li>@endif
    @if(in_array('3rd_party_recaptcha_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/recaptcha*')?'active':''}}"><a href="{{route('admin.business-settings.recaptcha_index')}}">{{\App\CentralLogics\translate('Recaptcha')}}</a></li>@endif
    @if(in_array('3rd_party_google_api_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/map-api-settings')?'active':''}}"><a href="{{route('admin.business-settings.map_api_settings')}}">{{\App\CentralLogics\translate('Google_Map_APIs')}}</a></li>@endif
    @if(in_array('3rd_party_punch_notification_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/fcm-index')?'active':''}}"><a href="{{route('admin.business-settings.fcm-index')}}">{{\App\CentralLogics\translate('Push_Notification')}}</a></li>@endif
    @if(in_array('3rd_party_firebase_message_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/firebase-message-config')?'active':''}}"><a href="{{route('admin.business-settings.firebase_message_config_index')}}">{{\App\CentralLogics\translate('Firebase_Message_Config')}}</a></li>@endif
    @if(in_array('3rd_party_social_media_login_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/social-media-login')?'active':''}}"><a href="{{route('admin.business-settings.social-media-login')}}">{{\App\CentralLogics\translate('social_media_login')}}</a></li>@endif
    @if(in_array('3rd_party_social_media_chat_access',$userPermissions))
    <li class="{{Request::is('admin/business-settings/social-media-chat')?'active':''}}"><a href="{{route('admin.business-settings.social-media-chat')}}">{{\App\CentralLogics\translate('social_media_chat')}}</a></li>@endif
</ul>
