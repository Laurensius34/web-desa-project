<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pengumuman>
 */
class PengumumanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'     => fake()->sentence(),
            'author_id' => User::factory(),
            'excerpt'   => fake()->paragraph(),
            'slug'      => Str::slug(fake()->slug()),
            'body'      => fake()->paragraphs(3, true),
            'start_at'  => fake()->dateTimeBetween('-1 month', '+1 month'),
            'end_at'    => fake()->boolean() ? fake()->dateTimeBetween('+1 month', '+2 months') : null,
            'days'      => fake()->boolean() ? ['Monday', 'Wednesday', 'Friday'] : null,
        ];
    }
}