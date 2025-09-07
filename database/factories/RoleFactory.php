<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $roles = ['admin', 'member', 'editor', 'viewer', 'manger', 'employee'];
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement($this->roles),
            'description' => $this->faker->text(),
        ];
    }
}
