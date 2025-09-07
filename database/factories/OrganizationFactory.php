<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Organization>
 */
class OrganizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'description' => $this->faker->paragraph(),
            'logo' => $this->faker->imageUrl(),
            'creator_id'=>User::factory()
        ];
    }
    public function configure()
    {
        return $this->afterCreating(function ($organization) {
            // Optional: Create default admin user for organization
            $admin = User::factory()->create([
                'email' => 'admin_'.Str::random(8).'@'.$organization->slug.'.com'
            ]);
            $role = Role::firstOrCreate(['name' => 'admin']);
            $organization->memberships()->create([
                'user_id' => $admin->id,
                'role_id' => $role->id,
                'membershipable_id' => $organization->id,
                'membershipable_type' => Organization::class,
            ]);
        });
    }

    // States
    public function active()
    {
        return $this->state(['status' => 'active']);
    }

    public function inactive()
    {
        return $this->state(['status' => 'inactive']);
    }
}
