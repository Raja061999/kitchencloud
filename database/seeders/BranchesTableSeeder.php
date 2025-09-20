<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class BranchesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('branches')->insert([
            'id'              => 1,
            'restaurant_id'   => null,
            'name'            => 'Dubai',
            'email'           => 'branch@branch.com',
            'password'        => bcrypt('password@123'),
            'latitude'        => '25.12345667',
            'longitude'       => '55.12345667',
            'address'         => 'Hazi osman gani lane',
            'status'          => 1,
            'coverage'        => 3,
            'remember_token'  => null,
            'image'           => 'branch/./NgH8869DXKmyBODZuc7BTzdcgB3PXTBrLcIaxuFr.png',
            'phone'           => '1234567890',
            'Weekday_op_time' => '08:30',
            'Weekday_cl_time' => '17:30',
            'Weekend_op_time' => '06:00',
            'Weekend_cl_time' => '21:00',
        ]);
        DB::table('table_infos')->insert([
            'branch_id' => 1,
            'table_info' => '[{"table_name":"Table 1","seat_count":"10"}]',
        ]);
    }
}