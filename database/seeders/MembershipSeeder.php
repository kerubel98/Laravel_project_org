<?php

namespace Database\Seeders;

use App\Models\Membership;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MembershipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Membership::truncate();

        // Get all organizations
        $organizations = Organization::all();
        $adminRole = Role::where('name', 'admin')->first();
        $memberRole = Role::where('name', 'member')->first();
        $managerRole = Role::where('name', 'manger')->first();

        foreach ($organizations as $org) {
            // Create admin user for each org
            $admin = User::factory()->create([
                'name' => 'Admin ' . $org->name,
                'email' => 'admin@' . Str::slug($org->name) . '.com',
            ]);

            Membership::create([
                'user_id' => $admin->id,
                'role_id' => $adminRole->id,
                'membershipable_id' => $org->id,
                'membershipable_type' => Organization::class,
            ]);


            // Create 3-5 regular members for each org
            User::factory()
                ->count(rand(3, 5))
                ->create()
                ->each(function ($user) use ($org, $memberRole) {
                    Membership::create([
                        'user_id' => $user->id,
                        'role_id' => $memberRole->id,
                        'membershipable_id' => $org->id,
                        'membershipable_type' => Organization::class,
                    ]);
                });

            // Create 1-2 managers for each org
            User::factory()
                ->count(rand(1, 2))
                ->create()
                ->each(function ($user) use ($org, $managerRole) {
                    Membership::create([
                        'user_id' => $user->id,
                        'role_id' => $managerRole->id,
                        'membershipable_id' => $org->id,
                        'membershipable_type' => Organization::class,
                    ]);
                });
        }

        $this->command->info('Memberships seeded successfully!');
    }

}
