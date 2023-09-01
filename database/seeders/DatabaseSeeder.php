<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Term;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TermCategorySeeder::class,
            RolesSeeder::class,
            PermissionSeeder::class,
        ]);

        $super_admin = User::create([
            'name' => 'Super Admin',
            'email' => 'test@example.com',
            'password' => 'Super#123'
        ]);

        $super_admin->assignRole('super_admin');
        Term::factory()->count(100)->create();
    }
}
