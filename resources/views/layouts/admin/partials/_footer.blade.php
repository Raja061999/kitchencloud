<footer class="footer">
    <div class="row justify-content-between align-items-center gy-2">
        <div class="col-lg-4">
            <p class="text-capitalize text-center text-lg-left mb-0" style="display:none">
                {{\App\Model\BusinessSetting::where(['key'=>'footer_text'])->first()->value}}
            </p>
        </div>
        <div class="col-lg-8">
            <div class="d-flex justify-content-center justify-content-lg-end">
                <!-- List Dot -->
                <ul class="list-inline-menu justify-content-center">
                    @if(in_array('create_business_setup_access',$userPermissions))
                    <li>
                        <a href="{{route('admin.business-settings.ecom-setup')}}">
                            <span>{{\App\CentralLogics\translate('Business')}} {{\App\CentralLogics\translate('setup')}}</span>
                            <i class="tio-settings"></i>
                        </a>
                    </li>
                    @endif
                    @if(in_array('adminpanel_settings_access',$userPermissions))
                    <li>
                        <a href="{{route('admin.settings')}}">
                            <span>{{\App\CentralLogics\translate('profile')}}</span>
                            <i class="tio-user"></i>
                        </a>
                    </li>
                    @endif
                    @if(in_array('Dashboard_page_access',$userPermissions))
                    <li>
                        <a href="{{route('admin.dashboard')}}">
                            <span>{{\App\CentralLogics\translate('Home')}}</span>
                            <i class="tio-home-outlined"></i>
                        </a>
                    </li>
                    @endif
                    {{-- <li>
                        <label class="badge badge-soft-success">
                            {{ translate('Software Version') }} : {{ env('SOFTWARE_VERSION') }}
                        </label>
                    </li> --}}
                </ul>
                <!-- End List Dot -->
            </div>
        </div>
    </div>
</footer>
