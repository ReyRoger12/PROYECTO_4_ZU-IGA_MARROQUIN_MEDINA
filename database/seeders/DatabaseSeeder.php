<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) {
            Category::firstOrCreate(['name' => 'Papelería de prueba']);
        }

        $this->call(DemoSeeder::class);
    }
}
