<?php

namespace App\Interfaces\Admin;

interface SystemInterface{
        public function fcm($id);
        public function dashboard();
        public function order_stats($request);
        public function order_stats_data();
        public function restaurant_data();
        public function settings();
        public function settings_update($request);
        public function settings_password_update($request);
        public function get_earning_statitics($request);
        public function ignore_check_order();


}
