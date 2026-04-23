<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;
    
    public function run(): void
    {
        $sweet = Category::where('name', 'Сладости')->first();
        $vegetables = Category::where('name', 'Овощи')->first();

        // Сладости
        $sweetProducts = [
            ['name' => 'Шоколад', 'description' => 'Вкусный шоколад для сладкоежек', 'price' => 150.00],
            ['name' => 'Печенье', 'description' => 'Хрустящее печенье с шоколадной крошкой', 'price' => 80.00],
            ['name' => 'Конфеты', 'description' => 'Разнообразные конфеты для сладкого настроения', 'price' => 120.00],
            ['name' => 'Мармелад', 'description' => 'Сладкий мармелад для детей и взрослых', 'price' => 90.00],
            ['name' => 'Карамель', 'description' => 'Хрустящая карамель со сливочным вкусом', 'price' => 75.00],
            ['name' => 'Пастила', 'description' => 'Мягкая пастила фруктовых вкусов', 'price' => 85.00],
            ['name' => 'Зефир', 'description' => 'Воздушный зефир в шоколаде', 'price' => 110.00],
            ['name' => 'Вафли', 'description' => 'Хрустящие вафли с разными начинками', 'price' => 95.00],
            ['name' => 'Тирамису', 'description' => 'Итальянский десерт с маскарпоне и какао', 'price' => 200.00],
            ['name' => 'Эклеры', 'description' => 'Воздушные эклеры с кремом', 'price' => 130.00],
            ['name' => 'Пряники', 'description' => 'Ароматные пряники с медом и пряностями', 'price' => 70.00],
            ['name' => 'Финики', 'description' => 'Сладкие финики в шоколадной глазури', 'price' => 180.00],
            ['name' => 'Нуга', 'description' => 'Нежная нуга с орехами и медом', 'price' => 140.00],
            ['name' => 'Ирис', 'description' => 'Сливочный ирис тонкий слой', 'price' => 60.00],
            ['name' => 'Халва', 'description' => 'Сладкая халва из кунжута', 'price' => 125.00],
        ];

        foreach ($sweetProducts as $product) {
            Product::create(array_merge($product, ['category_id' => $sweet->id]));
        }

        // Овощи
        $vegetableProducts = [
            ['name' => 'Морковь', 'description' => 'Свежая морковь для здорового питания', 'price' => 20.00],
            ['name' => 'Помидор', 'description' => 'Сочные помидоры для салатов и соусов', 'price' => 30.00],
            ['name' => 'Огурец', 'description' => 'Свежие огурцы для салатов и закусок', 'price' => 25.00],
            ['name' => 'Капуста', 'description' => 'Хрустящая белокочанная капуста', 'price' => 35.00],
            ['name' => 'Свекла', 'description' => 'Сладкая свекла для супов и салатов', 'price' => 28.00],
            ['name' => 'Картофель', 'description' => 'Качественный картофель для кулинарии', 'price' => 15.00],
            ['name' => 'Лук репчатый', 'description' => 'Острый репчатый лук', 'price' => 18.00],
            ['name' => 'Чеснок', 'description' => 'Ароматный чеснок для приготовления', 'price' => 40.00],
            ['name' => 'Перец болгарский', 'description' => 'Сладкий болгарский перец красный', 'price' => 50.00],
            ['name' => 'Баклажан', 'description' => 'Нежный баклажан фиолетового цвета', 'price' => 45.00],
            ['name' => 'Кабачок', 'description' => 'Молодой кабачок для супов', 'price' => 32.00],
            ['name' => 'Брокколи', 'description' => 'Полезная брокколи богатая витаминами', 'price' => 55.00],
            ['name' => 'Цветная капуста', 'description' => 'Нежная цветная капуста для гарниров', 'price' => 52.00],
            ['name' => 'Редис', 'description' => 'Острый редис для салатов', 'price' => 22.00],
            ['name' => 'Тыква', 'description' => 'Сладкая тыква для выпечки и каш', 'price' => 38.00],
        ];

        foreach ($vegetableProducts as $product) {
            Product::create(array_merge($product, ['category_id' => $vegetables->id]));
        }
    }
}
