<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class gallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $galleries = [
            [
                'id' => '1',
                'category' => 'Celebration',
                'created_at' => null,
                'updated_at' => null,
                'deleted_at' => null,
                'status' => '1'
            ],
            [      
                'id' => '2',
                'category' => 'Ambience',
                'created_at' => null,
                'updated_at' => null,
                'deleted_at' => null,
                'status' => '1'
            ],                     
            [     
                'id' => '3',
                'category' => 'Events',
                'created_at' => null,
                'updated_at' => null,
                'deleted_at' => null,
                'status' => '1'             
            ],      
            [
                'id' => '4',
                'category' => 'Happy customer',
                'created_at' => null,
                'updated_at' => null,
                'deleted_at' => null,
                'status' => '1'     
            ]
        ];
        
        DB::table('galleries')->insert($galleries);
    }
}
