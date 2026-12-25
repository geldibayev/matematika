<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class TermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Rows keep their production ids; category_id and user_id match TermCategorySeeder and DatabaseSeeder order.
     */
    public function run(): void
    {
        $terms = File::json(database_path('seeders/data/terms.json'), JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($terms): void {
            foreach (array_chunk($terms, 500) as $chunk) {
                DB::table('terms')->insert($chunk);
            }
        });
    }
}
