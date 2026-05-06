<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@example.com',
            'api_key' => \Illuminate\Support\Str::random(32),
        ]);
        $company->createToken('default')->plainTextToken;
    }
}
