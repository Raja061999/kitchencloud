<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
class OAuthClientsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $clients = [
            [
                'id' => 1,
                'user_id' => null,
                'name' => 'Laravel Personal Access Client',
                'secret' => 'z5ky1aF18fNgAczYo0W2MdglqUxpyt0KsKdmbRIt',
                'provider' => null,
                'redirect' => 'http://localhost',
                'personal_access_client' => 1,
                'password_client' => 0,
                'revoked' => 0,
                'created_at' => '2021-01-05 18:07:29',
                'updated_at' => '2021-01-05 18:07:29',
            ],
            [
                'id' => 2,
                'user_id' => null,
                'name' => 'Laravel Password Grant Client',
                'secret' => 'clk5DEe0ANVDYwD79OUYBkLcZ6CLSykUvULubUuk',
                'provider' => 'users',
                'redirect' => 'http://localhost',
                'personal_access_client' => 0,
                'password_client' => 1,
                'revoked' => 0,
                'created_at' => '2021-01-05 18:07:29',
                'updated_at' => '2021-01-05 18:07:29',
            ],
            // Add more clients as needed
        ];

        foreach ($clients as $client) {
            DB::table('oauth_clients')->insert($client);
        }
    }
}