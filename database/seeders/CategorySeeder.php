<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['category_name' => 'CITY CAR', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['category_name' => 'Sports Car', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['category_name' => 'SUV', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['category_name' => 'Dirt Car', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);
    }
}
