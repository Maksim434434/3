<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Лазерные принтеры',
                'slug' => 'laser-printers',
                'description' => 'Монохромные и цветные лазерные принтеры для офиса и дома'
            ],
            [
                'name' => 'Струйные принтеры',
                'slug' => 'inkjet-printers',
                'description' => 'Струйные принтеры для фотопечати и документов'
            ],
            [
                'name' => 'МФУ (Многофункциональные устройства)',
                'slug' => 'mfu',
                'description' => 'Устройства 3-в-1: принтер, сканер, копир'
            ],
            [
                'name' => 'Картриджи',
                'slug' => 'cartridges',
                'description' => 'Оригинальные и совместимые картриджи для принтеров'
            ],
            [
                'name' => 'Бумага для принтеров',
                'slug' => 'printer-paper',
                'description' => 'Бумага различных форматов и плотностей'
            ],
            [
                'name' => '3D-принтеры',
                'slug' => '3d-printers',
                'description' => '3D принтеры для прототипирования и моделирования'
            ],
            [
                'name' => 'Запчасти для принтеров',
                'slug' => 'printer-parts',
                'description' => 'Запчасти и комплектующие для ремонта принтеров'
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']], 
                $categoryData
            );
        }

        $this->command->info('✅ Категории созданы/обновлены: ' . count($categories));
    }
}
