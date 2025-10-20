<?php
// File: database/factories/AdminFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Admin>
 */
class AdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // password
            'role' => 'admin',
            'is_active' => true,
            'bio' => fake()->sentence(10),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the admin should be a super admin.
     */
    public function superAdmin(): static
    {
        return $this->state(fn(array $attributes) => [
            'role' => 'super_admin',
        ]);
    }

    /**
     * Indicate that the admin should be inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the admin's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Create a content manager admin.
     */
    public function contentManager(): static
    {
        return $this->state(fn(array $attributes) => [
            'role' => 'admin',
            'bio' => 'Content management administrator',
        ]);
    }

    /**
     * Create a guest manager admin.
     */
    public function guestManager(): static
    {
        return $this->state(fn(array $attributes) => [
            'role' => 'admin',
            'bio' => 'Guest messages administrator',
        ]);
    }
}

// File: database/factories/AdminPermissionFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdminPermission>
 */
class AdminPermissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $groups = ['users', 'content', 'analytics', 'system'];

        return [
            'name' => fake()->unique()->slug(2),
            'display_name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'group' => fake()->randomElement($groups),
        ];
    }

    /**
     * Create a user management permission.
     */
    public function userManagement(): static
    {
        return $this->state(fn(array $attributes) => [
            'group' => 'users',
            'name' => 'manage_users',
            'display_name' => 'Manage Users',
            'description' => 'Create, edit, and delete users',
        ]);
    }

    /**
     * Create a content management permission.
     */
    public function contentManagement(): static
    {
        return $this->state(fn(array $attributes) => [
            'group' => 'content',
            'name' => 'manage_content',
            'display_name' => 'Manage Content',
            'description' => 'Create, edit, and delete content',
        ]);
    }
}
