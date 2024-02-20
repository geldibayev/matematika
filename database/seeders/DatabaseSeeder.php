<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Comment;
use App\Models\Term;
use App\Models\TikzImage;
use App\Models\User;
use Database\Factories\UserFactory;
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

        $commentator = User::create([
            'name' => 'Commentator',
            'email' => 'comment@gmail.com',
            'password' => 'Super#123'
        ]);

        $begench = User::create(['name' => 'begench', 'email' => 'begench@gmail.com', 'password' => 'Begench#2024']);
        $muhammed = User::create(['name' => 'muhammed', 'email' => 'muhammed@gmail.com', 'password' => 'Muhammed#2024']);
        $nawriz = User::create(['name' => 'nawriz', 'email' => 'nawriz@gmail.com', 'password' => 'Nawriz#2024']);
        $damir = User::create(['name' => 'damir', 'email' => 'damir@gmail.com', 'password' => 'Damir#2024']);

        $super_admin->assignRole('super_admin');
        $commentator->assignRole('commentator');
        $begench->assignRole('admin');
        $muhammed->assignRole('admin');
        $nawriz->assignRole('admin');
        $damir->assignRole('admin');

        Term::factory()->count(100)->create();
        User::factory()->count(20)->afterCreating(function ($user){
            $user->assignRole('user');
        })->create();
        Comment::factory()->count(200)->create();
        TikzImage::factory()->count(300)->create();
    }
}
