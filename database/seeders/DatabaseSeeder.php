<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {


        $this->call(RoleSeeder::class);
        $this->call(OrganizationSeeder::class);
        $this->call(MembershipSeeder::class);
        $this->call(GroupSeeder::class);

    }
}
