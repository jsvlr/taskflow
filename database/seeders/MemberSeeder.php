<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate([
            'name' => 'member',
            'guard_name' => 'web',
        ]);

        $member = User::firstOrCreate(
            ['email' => 'member@example.com'],
            User::factory()->raw([
                'name' => 'Task Member',
                'email' => 'member@example.com',
            ]),
        );

        $member->assignRole($role);
    }
}
