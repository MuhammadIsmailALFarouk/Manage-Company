<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nameCompany = fake()->unique()->company();
        return [
            'logo' => null,
            'name' =>$nameCompany,
            'slug' => Str::slug($nameCompany),
            'industry' => fake()->randomElement([
                'IT & Technology',
                'Finance',
                'Healthcare'
            ]),
            'email' => fake()->unique()->companyEmail(),
            'phone'=> fake()->unique()->phoneNumber(),
            'website'=> 'www.' . Str::slug($nameCompany) . '.com',
            'city' => fake()->randomElement([
                'Jakarta Pusat',
                'Jakarta Utara',
                'Jakarta Selatan',
                'Jakarta Barat'
            ]),
            'country'=>'Indonesia',
            'status' => fake()->randomElement([
                'active',
                'inactive'
            ])
        ];
    }
}
