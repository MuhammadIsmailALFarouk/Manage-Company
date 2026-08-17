<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\DetailCompany;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetailCompany>
 */
class DetailCompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'companies_id'=>Company::factory(),
            'logo'=>fake()->imageUrl(),
            'description'=>fake()->paragraphs(20,true),
            'addres'=>fake()->address()
        ];
    }
}
