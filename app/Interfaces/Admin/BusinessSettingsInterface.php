<?php

namespace App\Interfaces\Admin;

interface BusinessSettingsInterface{
    public function restaurant_index();
    public function currency_symbol_position($side);
    public function maintenance_mode();
    public function restaurant_setup($request);
    public function mail_send($request);
    public function mail_config($request);
    public function mail_config_status($status);
    public function payment_update($request, $name);
    public function currency_store($request);
    public function currency_update($request,$id);
    public function currency_delete($id);
    public function terms_and_conditions();
    public function terms_and_conditions_update($request);
    public function privacy_policy();
    public function privacy_policy_update($request);
    public function about_us();
    public function about_us_update($request);
    public function fcm_index();
    public function update_fcm($request);
    public function update_map_api($request);
    public function recaptcha_update($request);
    public function return_page_index($request);
    public function return_page_update($request);
    public function cancellation_page_index($request);
    public function copy_rights__page_save($request);
    public function cancellation_page_update($request);
    public function app_setting_update($request);
    public function firebase_message_config($request);
    public function firebase_message_config_file_gen();
    public function social_media_store($request);
    public function social_media_edit($request);
    public function social_media_update($request);
    public function social_media_delete($request);
    public function social_media_status_update($request);
    public function update_otp($request);
    public function cookies_setup_update($request);
    public function delivery_fee_setup_update($request);
    public function change_social_login_status($medium, $status);
    public function social_media_chat();
    public function update_media_chat($request);
}
