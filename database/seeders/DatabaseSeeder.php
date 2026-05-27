<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio; // Підключаємо нашу модель

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Створюємо першу роботу
        Portfolio::create([
            'title' => 'Король-відьмак з Ангмару',
            'description' => 'Деталізований ескіз на нозі',
            'image_path' => 'witch_king.jpg', // Поки що просто назва файлу
            'style' => 'Дарк-фентезі'
        ]);

        // Створюємо другу роботу
        Portfolio::create([
            'title' => 'Череп з кинджалом',
            'description' => 'Класичний кольоровий малюнок',
            'image_path' => 'skull.jpg',
            'style' => 'Олдскул'
        ]);
    }
}
