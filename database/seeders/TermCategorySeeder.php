<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TermCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('term_categories')->insert([
            ['category_name' => 'A', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Á', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'B', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'D', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'E', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'F', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'G', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Ǵ', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'H', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'X', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Í', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'I', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'J', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'K', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Q', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'L', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'M', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'N', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Ń', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'O', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Ó', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'P', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'R', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'S', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'T', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'U', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Ú', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'V', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'W', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Y', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Z', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'C', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Sh', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Ch', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
