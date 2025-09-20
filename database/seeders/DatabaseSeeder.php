<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\roleTableSeeder;
use Database\Seeders\RootUserPermissionSeeder;
use Database\Seeders\RootUserRoleSeeder;
use Database\Seeders\CustomerSeeder;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
         $this->call([
            PermissionSeeder::class,
            roleTableSeeder::class,
            RootUserPermissionSeeder::class,
            RootUserRoleSeeder::class,
            AdminTableSeeder::class,
            gallerySeeder::class,
            galleryCategorySeeder::class,
            BranchesTableSeeder::class,
            TableInfoSeeder::class,
            CustomerSeeder::class,
            BusinessSettingsTableSeeder::class,
            CurrencyTableSeeder::class,
            OAuthClientsTableSeeder::class,
         ]);
    }
}
