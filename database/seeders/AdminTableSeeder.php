<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Model\Admin;

class AdminTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = Role::whereIn('id', [1, 2])->get();
        $adminsData = [
            [
                'f_name' => 'Magesh',
                'l_name' => 'Kumar',
                'phone' => '9876543210',
                'email' => 'admin@admin.com',
                'password' => bcrypt('password')
            ],
            [
                'f_name' => 'Root',
                'l_name' => 'User',
                'phone' => '1234578912',
                'email' => 'itadmin@cloudrevelinnovation.com',
                'password' => bcrypt('rId5Yic#drE')
            ]
        ];

        foreach ($adminsData as $adminData) {
            $admin = Admin::create($adminData);

            if ($adminData['email'] === 'admin@admin.com') {
                $admin->assignRole($roles->where('id', 1)->first());
            } elseif ($adminData['email'] === 'itadmin@cloudrevelinnovation.com') {
                $admin->assignRole($roles->where('id', 2)->first());
            }
        }
    }

}
