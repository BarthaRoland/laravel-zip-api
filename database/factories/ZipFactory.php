<?php

namespace Database\Factories;

use App\Models\Iranyitoszam;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * 
 */
class ZipFactory extends Factory
{
    use RefreshDatabase;
    protected $model = Iranyitoszam::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
        ];
    }
}
