<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Organization;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Membership>
 */
class MembershipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'role_id' => Role::factory(),
            'membershipable_id' => Organization::factory(),
            'membershipable_type' => Organization::class,
        ];
    }

    public function configure(): MembershipFactory|Factory
    {
        return $this->afterCreating(function ($membership) {
            // Ensure polymorphic relation is set
            $membership->membershipable()->associate(
                $membership->membershipable_type === Organization::class
                    ? Organization::find($membership->membershipable_id)
                    : Group::find($membership->membershipable_id)
            )->save();
        });
    }

    // States
    public function forOrganization($organization = null): MembershipFactory|Factory
    {
        return $this->state([
            'membershipable_id' => $organization ?? Organization::factory(),
            'membershipable_type' => Organization::class,
        ]);
    }

    public function forGroup($group = null): MembershipFactory|Factory
    {
        return $this->state([
            'membershipable_id' => $group ?? Group::factory(),
            'membershipable_type' => Group::class,
        ]);
    }

    public function withAdminRole(): MembershipFactory|Factory
    {
        return $this->state([
            'role_id' => Role::firstOrCreate(['name' => 'admin'])->id,
        ]);
    }

    public function active(): MembershipFactory|Factory
    {
        return $this->state(['status' => 'active']);
    }
}
