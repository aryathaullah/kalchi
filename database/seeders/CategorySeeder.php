<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder{
    public function run(): void{
        foreach (['Savoury', 'Refreshing', 'Fresh Cut'] as $name) {
            Category::updateOrCreate(['name' => $name]);
        }
    }
}
