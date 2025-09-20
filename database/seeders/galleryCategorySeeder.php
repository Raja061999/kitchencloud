<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class galleryCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $galleries_category = [
            [
                'id' => '1',
                'category_id' => '1',
                'images' => '[{"filename":"gallery\/.\/TEBtgVxC2A6SL31DbFi5blCpzAlcbXBS3s0tglEL.png"},{"filename":"gallery\/.\/CKH9QaAflSzZeLgmlFoG1sLoxNUzhetIURqujA2Q.png"}]',
                'caption' => 'Birthday party',
                'created_at' => null,
                'updated_at' => null,
                'deleted_at' => null
            ],
            [
                'id' => '2',
                'category_id' => '2',
                'images' => '[{"filename":"gallery\/.\/DNHdBGJxkfYkss5RyD1saJg9t7u0nas9liSgcATl.png"},{"filename":"gallery\/.\/WNAo4WXJCMmKjdBGjvaOvKGUnhT1SQuAbd7TyU8j.png"},{"filename":"gallery\/.\/BcPoDu3khih7sUnvTvUC8b713x7RnDjgvhHgfwiM.png"},{"filename":"gallery\/.\/rd5Hv6V1EoNjolfI7J8QlmmJYaWRg1YA2CXUPS1I.png"},{"filename":"gallery\/.\/hYRgn1WcOrGXDQYsRehp2xgtgCZgHHuobNus772r.png"}]',
                'caption' => 'Birthday party',
                'created_at' => null,
                'updated_at' => null,
                'deleted_at' => null
            ],
            [
                'id' => '3',
                'category_id' => '3',
                'images' => '[{"filename":"gallery\/.\/ebFt208IDeucxhhJNvseBxV8SkGz9KmyWqlaeWVN.png"},{"filename":"gallery\/.\/MACZptn1nyy4qPl2dbOfpULyjRHnHYwpSZvLgc5L.png"},{"filename":"gallery\/.\/TtLeEfkuWjFf3ZUdUKzizZN7616SiNL7GjuBAy1m.png"},{"filename":"gallery\/.\/hyZyAnidUzKAl8ooIp8OzVlEok1kgzlTwbJf5kVv.png"}]',
                'caption' => 'Birthday party',
                'created_at' => null,
                'updated_at' => null,
                'deleted_at' => null
            ],
            [
                'id' => '4',
                'category_id' => '4',
                'images' => '[{"filename":"gallery\/.\/CvMnSblciG2dpGTOkRDxk6fUgRyxzknG5tK8Mmjo.png"},{"filename":"gallery\/.\/yCUdzzqFjAa4nhzqnV75KTbEVGLY6bo8OVGRkjLO.png"},{"filename":"gallery\/.\/kdITp0C032NkFSfQWZNhI7Xx94ublUs8p5JPGfod.png"}]',
                'caption' => 'Birthday party',
                'created_at' => null,
                'updated_at' => null,
                'deleted_at' => null
            ],
            
        ];

        DB::table('gallery_categories')->insert($galleries_category);
    }
}
