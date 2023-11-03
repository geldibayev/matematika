<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('permissions')->insert([
            ['name' => 'crud terms', 'guard_name' => 'web'],
            ['name' => 'crud users', 'guard_name' => 'web'],
            ['name' => 'write comments', 'guard_name' => 'web'],
        ]);

        $super_admin = Role::findById(1);
        $admin = Role::findById(2);
        $commentator = Role::findById(4);

        $crud_terms = Permission::findById(1);
        $crud_users = Permission::findById(2);
        $write_comments = Permission::findById(3);

        $super_admin->givePermissionTo($crud_users, $crud_terms, $write_comments);
        $admin->givePermissionTo($crud_terms, $write_comments);
        $commentator->givePermissionTo($write_comments);
    }
}
