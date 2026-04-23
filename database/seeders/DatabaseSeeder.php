<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Администратор',
                'password' => 'password',
            ],
        );

        $categories = [
            ['name' => 'Электроника', 'description' => 'Гаджеты и аксессуары'],
            ['name' => 'Книги', 'description' => 'Печатные и электронные издания'],
            ['name' => 'Одежда', 'description' => 'Повседневная и деловая'],
        ];

        foreach ($categories as $data) {
            Category::query()->firstOrCreate(
                ['name' => $data['name']],
                ['description' => $data['description']],
            );
        }

        $samples = [
            ['name' => 'Беспроводные наушники', 'description' => 'Шумоподавление, 30 ч автономности', 'price' => 8990, 'category' => 'Электроника'],
            ['name' => 'Умные часы', 'description' => 'Пульс, GPS, защита от воды', 'price' => 12490, 'category' => 'Электроника'],
            ['name' => 'Laravel в действии', 'description' => 'Практическое руководство по фреймворку', 'price' => 2100, 'category' => 'Книги'],
            ['name' => 'Vue.js 3', 'description' => 'Composition API и экосистема', 'price' => 1890, 'category' => 'Книги'],
            ['name' => 'Худи с капюшоном', 'description' => 'Хлопок, универсальный чёрный', 'price' => 3490, 'category' => 'Одежда'],
            ['name' => 'Джинсы slim', 'description' => 'Стрейч, классический синий', 'price' => 4290, 'category' => 'Одежда'],
        ];

        foreach ($samples as $row) {
            $category = Category::query()->where('name', $row['category'])->first();
            if (! $category) {
                continue;
            }
            Product::query()->firstOrCreate(
                ['name' => $row['name']],
                [
                    'description' => $row['description'],
                    'price' => $row['price'],
                    'category_id' => $category->id,
                ],
            );
        }
    }
}
