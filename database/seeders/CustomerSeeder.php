<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Model\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Customer::create([
         'username'=>'walk In Customer',
         'email'=>'walkincustomer.com',
         'address'=>null,
         'phone'=>null,
         'is_email_verified'=>"0",
         'is_phone_verified'=>"0",
         'status'=>1,
         'is_active'=>1,
         'image'=>" ",
         'alter_data'=>" "
        ]);
    }
}
