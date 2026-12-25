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
        $passwords = config('app.seed_passwords');

        foreach ($passwords as $user => $password) {
            if (blank($password)) {
                throw new \RuntimeException('SEED_'.strtoupper($user).'_PASSWORD is not set in .env');
            }
        }

        $this->call([
            RolesSeeder::class,
            TermCategorySeeder::class,
            PermissionSeeder::class,
        ]);

        $super_admin = User::create(['name' => 'Super Admin', 'email' => 'test@example.com', 'password' => $passwords['super_admin']]);
        $commentator = User::create(['name' => 'Commentator', 'email' => 'comment@gmail.com', 'password' => $passwords['commentator']]);
        $begench = User::create(['name' => 'begench', 'email' => 'begench@gmail.com', 'password' => $passwords['begench']]);
        $muhammed = User::create(['name' => 'muhammed', 'email' => 'muhammed@gmail.com', 'password' => $passwords['muhammed']]);
        $nawriz = User::create(['name' => 'nawriz', 'email' => 'nawriz@gmail.com', 'password' => $passwords['nawriz']]);
        $damir = User::create(['name' => 'damir', 'email' => 'damir@gmail.com', 'password' => $passwords['damir']]);

        $super_admin->assignRole('super_admin');
        $commentator->assignRole('commentator');
        $begench->assignRole('admin');
        $muhammed->assignRole('admin');
        $nawriz->assignRole('admin');
        $damir->assignRole('admin');

//        Term::factory()->count(100)->create();
//        Comment::factory()->count(200)->create();
//        TikzImage::factory()->count(300)->create();
    }
}
