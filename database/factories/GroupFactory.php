<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<Group>
 */
class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Group::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(3, true),
            'description' => $this->faker->paragraph,
            'code' => Str::orderedUuid(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'type' => $this->faker->randomElement(['unit','department', 'team', 'project']),
            // owner_id and owner_type will be set in configure()
        ];
    }

    public function configure(): self
    {
        return $this->afterCreating(function (Group $group) {
            // Set polymorphic owner (Organization or User)
            $owner = $this->determineOwner();
            $group->owner()->associate($owner)->save();

            // Setup roles if they don't exist
            $adminRole = Role::firstOrCreate(['name' => 'group_admin']);
            $memberRole = Role::firstOrCreate(['name' => 'group_member']);

            // Create admin membership
            $admin = User::factory()->create([
                'email' => 'group_admin_'.Str::random(8).'@example.com'
            ]);

            $group->memberships()->create([
                'user_id' => $admin->id,
                'role_id' => $adminRole->id
            ]);
            $this->createGroupMembers($group, $memberRole);
        });
    }

    protected function determineOwner()
    {
        // 70% chance to be owned by organization, 30% by user
        if ($this->faker->boolean(70)) {
            return Organization::inRandomOrder()->first()
                ?? Organization::factory()->create();
        }

        return User::inRandomOrder()->first()
            ?? User::factory()->create();
    }

    protected function createGroupMembers(Group $group, Role $memberRole, int $count = null)
    {
        $count = $count ?? $this->faker->numberBetween(3, 5);

        User::factory()
            ->count($count)
            ->sequence(fn () => ['email' => 'group_member_'.Str::random(8).'@example.com'])
            ->create()
            ->each(function ($user) use ($group, $memberRole) {
                $group->memberships()->create([
                    'user_id' => $user->id,
                    'role_id' => $memberRole->id
                ]);
            });
    }

    // States for different scenarios
    public function ownedByOrganization(): self
    {
        return $this->afterCreating(function (Group $group) {
            $org = Organization::inRandomOrder()->first()
                ?? Organization::factory()->create();
            $group->owner()->associate($org)->save();
        });
    }

    public function ownedByUser(): self
    {
        return $this->afterCreating(function (Group $group) {
            $user = User::inRandomOrder()->first()
                ?? User::factory()->create();
            $group->owner()->associate($user)->save();
        });
    }

    public function withMembers(int $count): self
    {
        return $this->afterCreating(function (Group $group) use ($count) {
            $role = Role::firstOrCreate(['name' => 'group_member']);
            $this->createGroupMembers($group, $role, $count);
        });
    }

    public function withSpecificMembers(User ...$users): self
    {
        return $this->afterCreating(function (Group $group) use ($users) {
            $role = Role::firstOrCreate(['name' => 'group_member']);
            foreach ($users as $user) {
                $group->memberships()->create([
                    'user_id' => $user->id,
                    'role_id' => $role->id
                ]);
            }
        });
    }
}
