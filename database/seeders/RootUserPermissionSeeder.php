<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class RootUserPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminPermission = [
            [ 'name' => 'system_settings_management_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'create_business_setup_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'business_setup_delivery_fee_setup_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'business_setup_otp_and_login_setup_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'business_setup_cookies_setup_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'create_branch_setup_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'add_new_branch_setup_page_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'branch_setup_list_page_access', 'guard_name' => 'admin' ],//
            [ 'name' => '3rd_party_page_access', 'guard_name' => 'admin'],//
            [ 'name' => '3rd_party_mail_config_access', 'guard_name' => 'admin' ],//
            [ 'name' => '3rd_party_payment_method_access', 'guard_name' => 'admin' ],//
            [ 'name' => '3rd_party_recaptcha_access', 'guard_name' => 'admin' ],//
            [ 'name' => '3rd_party_google_api_access', 'guard_name' => 'admin' ],//
            [ 'name' => '3rd_party_punch_notification_access', 'guard_name' => 'admin' ],//
            [ 'name' => '3rd_party_firebase_message_access', 'guard_name' => 'admin' ],//
            [ 'name' => '3rd_party_social_media_login_access', 'guard_name' => 'admin' ],//
            [ 'name' => '3rd_party_social_media_chat_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'create_page_media_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'page_media_add_pages_page_access', 'guard_name' => 'admin' ],//
            [ 'name' => 'pages_aboutus_access', 'guard_name' => 'admin' ],
            [ 'name' => 'pages_termsandcondition_access', 'guard_name' => 'admin' ],
            [ 'name' => 'pages_privacy_policy_access', 'guard_name' => 'admin' ],
            [ 'name' => 'pages_cancellation_policy', 'guard_name' => 'admin' ],
            [ 'name' => 'pages_refund_policy', 'guard_name' => 'admin' ],
            [ 'name' => 'pages_return_policy', 'guard_name' => 'admin' ],
            [ 'name' => 'pages_media_social_media_page_access', 'guard_name' => 'admin' ],
            [ 'name' => 'pages_media_add_social_media_access', 'guard_name' => 'admin' ],
            [ 'name' => 'view_social_media_table_access', 'guard_name' => 'admin' ],
            [ 'name' => 'system_setup_page_access', 'guard_name' => 'admin' ],
            [ 'name' => 'system_setup_app_settings_access', 'guard_name' => 'admin' ],
            [ 'name' => 'system_setup_clean_database_access', 'guard_name' => 'admin' ],
            [ 'name' => 'system_setup_location_setup', 'guard_name' => 'admin' ],
            [ 'name' => 'maintenanace_mode_access', 'guard_name' => 'admin' ],
            [ 'name' => 'change_copy_rights', 'guard_name' => 'admin' ],



     ];
     Permission::insert($adminPermission);
    }
}
