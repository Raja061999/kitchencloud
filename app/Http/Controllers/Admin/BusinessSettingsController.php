<?php

namespace App\Http\Controllers\Admin;

use App\Model\Currency;
use App\Model\SocialMedia;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use App\Model\BusinessSetting;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\Core;
use App\Interfaces\Admin\BusinessSettingsInterface;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Mail;
use App\Model\Copy_right;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class BusinessSettingsController extends Controller
{

        private BusinessSettingsInterface $service;
        private Core $core;
        private SocialMedia $social_media;

    public function __construct(
        BusinessSettingsInterface $service,Core $core,SocialMedia $social_media) {
        $this->service = $service;
        $this->core = $core;
        $this->social_media = $social_media;
    }


    public function restaurant_index()
    {
        $this->core->global_gate('create_business_setup_access');

        $response = $this->service->restaurant_index();
        return $response;
    }


    public function currency_symbol_position($side)
    {
        $response = $this->service->currency_symbol_position($side);
        return $response;
    }


    public function maintenance_mode()
    {
        $response = $this->service->maintenance_mode();
        return $response;
    }


    public function restaurant_setup(Request $request)
    {
        $response = $this->service->restaurant_setup($request);
        return $response;
    }


    public function mail_index()
    {
        return view('admin-views.business-settings.mail-index');
    }

    public function mail_send(Request $request)
    {
        $response = $this->service->mail_send($request);
        return $response;
    }


    public function mail_config(Request $request)
    {
        $response = $this->service->mail_config($request);
        return $response;
    }


    public function mail_config_status($status)
    {
        $response = $this->service->mail_config_status($status);
        return $response;
    }


    public function payment_index()
    {
        return view('admin-views.business-settings.payment-index');
    }


    public function payment_update(Request $request, $name)
    {
        $response = $this->service->payment_update($request, $name);
        return $response;
    }


    public function currency_index()
    {
        return view('admin-views.business-settings.currency-index');
    }


    public function currency_store(Request $request)
    {
        $response = $this->service->currency_store($request);
        return $response;
    }


    public function currency_edit($id)
    {
        $currency = $this->currency->find($id);
        return view('admin-views.business-settings.currency-update', compact('currency'));
    }


    public function currency_update(Request $request, $id)
    {
        $response = $this->service->currency_update($request, $id);
        return $response;
    }


    public function currency_delete($id)
    {
        $response = $this->service->currency_delete($id);
        return $response;
    }


    public function terms_and_conditions()
    {
        $response = $this->service->terms_and_conditions();
        return $response;
    }


    public function terms_and_conditions_update(Request $request)
    {
        $response = $this->service->terms_and_conditions_update($request);
        return $response;
    }


    public function privacy_policy()
    {
        $response = $this->service->privacy_policy();
        return $response;
    }


    public function privacy_policy_update(Request $request)
    {
        $response = $this->service->privacy_policy_update($request);
        return $response;
    }


    public function about_us()
    {
        $this->core->global_gate('page_media_add_pages_page_access');
        $response = $this->service->about_us();
        return $response;
    }


    public function about_us_update(Request $request)
    {
        $response = $this->service->about_us($request);
        return $response;
    }


    public function fcm_index()
    {
        $response = $this->service->fcm_index();
        return $response;
    }


    public function update_fcm(Request $request)
    {
        $response = $this->service->update_fcm($request);
        return $response;
    }


    public function update_fcm_messages(Request $request)
    {
        $response = $this->service->update_fcm_messages($request);
        return $response;
    }


    public function map_api_settings(): View|Factory|Application
    {
        return view('admin-views.business-settings.map-api');
    }


    public function update_map_api(Request $request)
    {
        $response = $this->service->update_map_api($request);
        return $response;
    }

    public function recaptcha_index(Request $request): View|Factory|Application
    {
        return view('admin-views.business-settings.recaptcha-index');
    }


    public function recaptcha_update(Request $request)
    {
        $response = $this->service->recaptcha_update($request);
        return $response;
    }


    public function return_page_index(Request $request)
    {
        $response = $this->service->return_page_index($request);
        return $response;
    }


    public function return_page_update(Request $request)
    {
        $response = $this->service->return_page_update($request);
        return $response;
    }


    public function refund_page_index(Request $request)
    {
        $response = $this->service->refund_page_index($request);
        return $response;
    }



    public function refund_page_update(Request $request)
    {
        $response = $this->service->refund_page_update($request);
        return $response;
    }


    public function cancellation_page_index(Request $request): View|Factory|Application
    {
        $response = $this->service->refund_page_update($request);
        return $response;
    }


    public function copy_rights__page_index(Request $request): View|Factory|Application
    {
        $copyright = Copy_right::firstOrNew([]); // Retrieve existing copyright or create a new one
        return view('admin-views.business-settings.copy-rights', compact('copyright'));
    }

    public function copy_rights__page_save(Request $request)
    {

        $response = $this->service->copy_rights__page_save($request);
        return $response;
    }


    public function cancellation_page_update(Request $request)
    {
        $response = $this->service->cancellation_page_update($request);
        return $response;
    }


    public function app_setting_index()
    {

        $this->core->globalgate('system_setup_app_settings_access');

        return View('admin-views.business-settings.app-setting-index');
    }


    public function app_setting_update(Request $request)
    {
        $response = $this->service->cancellation_page_update($request);
        return $response;
    }


    public function firebase_message_config_index()
    {
        return View('admin-views.business-settings.firebase-config-index');
    }


    public function firebase_message_config(Request $request)
    {
        $response = $this->service->firebase_message_config($request);
        return $response;
    }

    /**
     * @return void
     */
    function firebase_message_config_file_gen()
    {
        $response = $this->service->firebase_message_config_file_gen();
        return $response;
    }


    public function social_media()
    {
        $this->core->global_gate('pages_media_add_social_media_access');
        return view('admin-views.business-settings.social-media');
    }


    public function fetch(Request $request)
    {
        if ($request->ajax()) {
            $data = $this->social_media->orderBy('id', 'desc')->get();
            return response()->json($data);
        }
    }

    public function social_media_store(Request $request)
    {
        $response = $this->service->social_media_store($request);
        return $response;
    }


    public function social_media_edit(Request $request)
    {
        $data = $this->social_media->where('id', $request->id)->first();
        return response()->json($data);
    }


    public function social_media_update(Request $request)
    {

        $response = $this->service->social_media_update($request);
        return $response;
    }


    public function social_media_delete(Request $request)
    {
        $response = $this->service->social_media_delete($request);
        return $response;
    }


    public function social_media_status_update(Request $request)
    {
        $response = $this->service->social_media_status_update($request);
        return $response;
    }


    public function otp_index()
    {
        return view('admin-views.business-settings.otp-setup');
    }


    public function update_otp(Request $request)
    {
        $response = $this->service->update_otp($request);
        return $response;
    }


    public function cookies_setup()
    {
        return view('admin-views.business-settings.cookies-setup');
    }


    public function cookies_setup_update(Request $request)
    {
        $response = $this->service->cookies_setup_update($request);
        return $response;
    }


    public function delivery_fee_setup()
    {
        return view('admin-views.business-settings.delivery-fee');
    }


    public function delivery_fee_setup_update(Request $request)
    {
        $response = $this->service->delivery_fee_setup_update($request);
        return $response;
    }


    public function social_media_login()
    {
        return view('admin-views.business-settings.social-media-login');
    }


    public function change_social_login_status($medium, $status)
    {

        $response = $this->service->change_social_login_status($medium, $status);
        return $response;
    }


    public function social_media_chat()
    {
        $response = $this->service->social_media_chat();
        return $response;
    }

    public function update_media_chat(Request $request)
    {
        $response = $this->service->update_media_chat($request);
        return $response;
    }
}
