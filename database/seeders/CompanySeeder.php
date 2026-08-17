<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\DetailCompany;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Company::factory(100)->create();
        DetailCompany::factory(100)->create();
    
    }
}
