<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Category::create([
            'name' => 'Сладости',
            'description' => 'Продукты для сладкоежек'
        ]);

        Category::create([
            'name' => 'Овощи',
            'description' => 'Свежие овощи для здорового питания'
        ]);
    }
}
