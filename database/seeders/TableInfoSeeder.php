<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Model\TableInfo;
class TableInfoSeeder extends Seeder
{
    public function run()
    {
        $num= array(
            array(
            'table_name' => "Table 1",
            'seat_count' => "15",
            )
        );
        TableInfo::create([
            'branch_id' => 1,
            'table_info' => json_encode($num),
        ]);

    }
}
