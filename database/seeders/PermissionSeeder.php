<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
        [ 'name' => 'Dashboard_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'Order_management_access', 'guard_name' => 'admin'],
        [ 'name' => 'create_orders_management_access', 'guard_name' => 'admin'],
        [ 'name' => 'all_order_page_access', 'guard_name' => 'admin'],
        ['name' => 'orders_search_access', 'guard_name' => 'admin'],
        [ 'name' => 'orders_export_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_pending_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_confirmed_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_processing_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_orderfordelivery_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_delivered_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_returned_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_failed_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_cancelled_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_management_access', 'guard_name' => 'admin'],
        [ 'name' => 'create_product_category_subcategory_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_create_category_access', 'guard_name' => 'admin'],
        [ 'name' => 'add_new_category_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_view_category_table_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_create_subcategory_access', 'guard_name' => 'admin'],
        [ 'name' => 'add_new_subcategory_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_view_subcategory_table_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_attribute_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'create_attribute_access', 'guard_name' => 'admin'],
        [ 'name' => 'view_attribute_table_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_create_product_access', 'guard_name' => 'admin'],
        [ 'name' => 'add_new_product_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_list_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_bulk_import_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_bulk_export_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'promotion_management_access', 'guard_name' => 'admin'],
        [  'name' => 'promotion_create_banner_access', 'guard_name' => 'admin'],
        [ 'name' => 'add_new_promotion_banner_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'view_promotion_banner_table_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'promotion_coupon_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'add_coupon_access', 'guard_name' => 'admin'],
        [ 'name' => 'view_coupon_table_access', 'guard_name' => 'admin'],

        [ 'name' => 'promotion_send_notification_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'send_notification_access', 'guard_name' => 'admin'],
        [ 'name' => 'view_notification_table_access', 'guard_name' => 'admin'],
        [ 'name' => 'support_and_help_management_access', 'guard_name' => 'admin'],
        [ 'name' => 'help_message_page_access', 'guard_name' => 'admin'],

        [ 'name' => 'report_and_analytics_management_access', 'guard_name' => 'admin'],
        [ 'name' => 'earning_report_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'order_report_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'Deliveryman_report_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_report_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'sales_report_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'user_management_access', 'guard_name' => 'admin'],
        [ 'name' => 'user_create_user_permission_access', 'guard_name' => 'admin'],
        [ 'name' => 'user_list_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'add_user_access', 'guard_name' => 'admin'],
        [ 'name' => 'roles_list_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'add_roles_access', 'guard_name' => 'admin'],
        [ 'name' => 'permission_list_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'add_permission_access', 'guard_name' => 'admin'],
        [ 'name' => 'customer_list_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'subscribed_email_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'product_review_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'create_deliveryman_access', 'guard_name' => 'admin'],
        [ 'name' => 'register_deliveryman_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'view_deliveryman_list_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'new_joining_request_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'joining_request_pending_delivery_man_access', 'guard_name' => 'admin'],
        [ 'name' => 'joining_request_denied_delivery_man_access', 'guard_name' => 'admin'],
        [ 'name' => 'deliveryman_reviews_list_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'edit_user_access', 'guard_name' => 'admin'],
        [ 'name' => 'delete_user_access', 'guard_name' => 'admin'],
        [ 'name' => 'edit_roles_access', 'guard_name' => 'admin'],
        [ 'name' => 'delete_role_access', 'guard_name' => 'admin'],
        [ 'name' => 'edit_permission_access', 'guard_name' => 'admin'],
        [ 'name' => 'delete_permission_access', 'guard_name' => 'admin'],
        [ 'name' => 'gallery_management_access', 'guard_name' => 'admin' ],
        [ 'name' => 'all_gallery_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'add_events_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'gallery_view_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'create_events_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'booking_management_access', 'guard_name' => 'admin' ],
        [ 'name' => 'all_booking_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'booking_incomplete_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'booking_pending_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'booking_confirmed_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'booking_reschedule_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'add_new_booking_access', 'guard_name' => 'admin' ],
        [ 'name' => 'feedback_management_access', 'guard_name' => 'admin' ],
        [ 'name' => 'all_feedback_page_access', 'guard_name' => 'admin' ],
        [ 'name' => 'adminpanel_settings_access', 'guard_name' => 'admin' ],
        [ 'name' => 'contact_feedback_list_access', 'guard_name' => 'admin'],
        [ 'name' => 'customer_feedback_list_access', 'guard_name' => 'admin'],
        [ 'name' => 'incomplete_booking_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'pending_booking_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'confirmed_booking_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'reschedule_booking_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'rejected_booking_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'cancelled_booking_page_access', 'guard_name' => 'admin'],
        [ 'name' => 'closed_booking_page_access', 'guard_name' => 'admin'],
        ['name' => 'add_new_contact_access', 'guard_name' => 'admin'],
        ['name' => 'add_new_customer_feedback_access', 'guard_name' => 'admin'],






     ];
        Permission::insert($permissions);
    }
}
