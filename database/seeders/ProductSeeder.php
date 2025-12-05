<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Лазерные принтеры (category_id: 1)
            [
                'name' => 'HP LaserJet Pro M404dn',
                'price' => 18999, // Без копеек
                'description' => 'Монохромный лазерный принтер, скорость печати 40 стр/мин',
                'category_slug' => 'laser-printers'
            ],
            [
                'name' => 'Canon i-SENSYS LBP623Cdw',
                'price' => 24999,
                'description' => 'Цветной лазерный принтер с Wi-Fi и двусторонней печатью',
                'category_slug' => 'laser-printers'
            ],
            [
                'name' => 'Xerox B205',
                'price' => 15999,
                'description' => 'Компактный лазерный принтер для малого офиса',
                'category_slug' => 'laser-printers'
            ],
            [
                'name' => 'Brother HL-L2350DW',
                'price' => 17499,
                'description' => 'Лазерный принтер с поддержкой беспроводной печати',
                'category_slug' => 'laser-printers'
            ],

            // Струйные принтеры (category_id: 2)
            [
                'name' => 'Epson L805',
                'price' => 21999,
                'description' => '6-цветный струйный фотопринтер с СНПЧ',
                'category_slug' => 'inkjet-printers'
            ],
            [
                'name' => 'Canon PIXMA G3411',
                'price' => 12999,
                'description' => 'Струйный принтер с непрерывной подачей чернил',
                'category_slug' => 'inkjet-printers'
            ],
            [
                'name' => 'HP DeskJet 2745',
                'price' => 6999,
                'description' => 'Компактный струйный МФУ для дома',
                'category_slug' => 'inkjet-printers'
            ],

            // МФУ (category_id: 3)
            [
                'name' => 'Canon i-SENSYS MF645Cx',
                'price' => 38999,
                'description' => 'Цветное лазерное МФУ А4 для рабочей группы',
                'category_slug' => 'mfu'
            ],
            [
                'name' => 'HP LaserJet Pro MFP M428fdw',
                'price' => 32999,
                'description' => 'Монохромное лазерное МФУ с автоподатчиком документов',
                'category_slug' => 'mfu'
            ],
            [
                'name' => 'Epson WorkForce Pro WF-3725DWF',
                'price' => 17999,
                'description' => 'Струйное МФУ с двусторонней печатью и факсом',
                'category_slug' => 'mfu'
            ],

            // Картриджи (category_id: 4)
            [
                'name' => 'Картридж HP 305A CF400A черный',
                'price' => 2999,
                'description' => 'Оригинальный картридж для HP LaserJet Pro M404',
                'category_slug' => 'cartridges'
            ],
            [
                'name' => 'Картридж Canon 045H цветной',
                'price' => 2499,
                'description' => 'Цветной картридж для Canon i-SENSYS',
                'category_slug' => 'cartridges'
            ],
            [
                'name' => 'Набор картриджей Epson T6731-T6736',
                'price' => 3999,
                'description' => 'Комплект из 6 картриджей для Epson L805',
                'category_slug' => 'cartridges'
            ],
            [
                'name' => 'Совместимый картридж Xerox 106R03589',
                'price' => 1799,
                'description' => 'Совместимый черный картридж для Xerox B205',
                'category_slug' => 'cartridges'
            ],

            // Бумага (category_id: 5)
            [
                'name' => 'Бумага SvetoCopy А4 500л 80г/м²',
                'price' => 399,
                'description' => 'Офисная бумага для повседневной печати',
                'category_slug' => 'printer-paper'
            ],
            [
                'name' => 'Бумага ColorCopy А4 250л 120г/м²',
                'price' => 899,
                'description' => 'Плотная бумага для цветной печати',
                'category_slug' => 'printer-paper'
            ],
            [
                'name' => 'Фотобумага Lomond А4 20л 230г/м² глянцевая',
                'price' => 699,
                'description' => 'Фотобумага для качественной печати фотографий',
                'category_slug' => 'printer-paper'
            ],

            // 3D-принтеры (category_id: 6)
            [
                'name' => 'Creality Ender 3 V2',
                'price' => 29999,
                'description' => '3D принтер с объемом печати 220x220x250 мм',
                'category_slug' => '3d-printers'
            ],
            [
                'name' => 'Anycubic Photon Mono X',
                'price' => 54999,
                'description' => 'Смоляной 3D принтер с монохромным экраном',
                'category_slug' => '3d-printers'
            ],
            [
                'name' => 'FlashForge Adventurer 3',
                'price' => 41999,
                'description' => 'Компактный 3D принтер с закрытой камерой',
                'category_slug' => '3d-printers'
            ],

            // Запчасти (category_id: 7)
            [
                'name' => 'Фотобарабан HP 85A',
                'price' => 4599,
                'description' => 'Фотобарабан для HP LaserJet Pro M404',
                'category_slug' => 'printer-parts'
            ],
            [
                'name' => 'Ролик захвата бумаги Canon',
                'price' => 1299,
                'description' => 'Ролик подачи бумаги для принтеров Canon',
                'category_slug' => 'printer-parts'
            ],
            [
                'name' => 'Печатающая головка Epson T6721',
                'price' => 7999,
                'description' => 'Печатающая головка для струйных принтеров Epson',
                'category_slug' => 'printer-parts'
            ],
            [
                'name' => 'Лазерный блок Samsung ML-2165',
                'price' => 3499,
                'description' => 'Лазерный блок для принтеров Samsung',
                'category_slug' => 'printer-parts'
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($products as $productData) {
            $categorySlug = $productData['category_slug'];
            unset($productData['category_slug']);

            $category = Category::where('slug', $categorySlug)->first();

            if ($category) {
                $productData['category_id'] = $category->id;

                $product = Product::updateOrCreate(
                    [
                        'name' => $productData['name'],
                        'category_id' => $category->id
                    ],
                    $productData
                );

                if ($product->wasRecentlyCreated) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            }
        }

        $this->command->info("✅ Товары обработаны:");
        $this->command->info("   - Создано: {$createdCount}");
        $this->command->info("   - Обновлено: {$updatedCount}");
    }
}
