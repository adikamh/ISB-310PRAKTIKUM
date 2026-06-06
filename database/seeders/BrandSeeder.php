<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('brands')->insert([
            ['nama_brand' => 'PAGANI', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama_brand' => 'MASERATIS', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama_brand' => 'NISSAN', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama_brand' => 'BMW', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);
    }
}
