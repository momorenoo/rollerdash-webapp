<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@rollerdash.test'],
            ['name' => 'Rollerdash Admin', 'password' => 'password'],
        );
        $admin->forceFill(['is_admin' => true])->save();

        $products = [
            // boots
            [
                'name' => 'Boots Cityrun Cristal 30% Carbon',
                'slug' => 'boots-cityrun-cristal',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'Boots inline skate Cityrun Cristal dengan konstruksi 30% carbon dan mounting 165mm untuk keseimbangan kenyamanan dan respons.',
                'category' => 'Boots Inline Skate',
                'price' => 5600000,
                'image_path' => 'images/boots/ctr-cristal.png',
                'colors' => ['Black', 'Pink', 'Silver'],
                'sizes' => ['29/190mm mt. 165mm', '30/195mm mt. 165mm', '31.5/200mm mt. 165mm'],
            ],
            [
                'name' => 'Boots Cityrun Vulcan 100% Carbon',
                'slug' => 'boots-cityrun-vulcan',
                'tagline' => 'Lincah buat keliling kota.',
                'description' => 'Introducing the NEW CITYRUN 2025 Step up your game with the latest boots from #cityrunskate !',
                'category' => 'Boots Inline Skate',
                'price' => 10912500,
                'image_path' => 'images/boots/ctr-vulcan.png',
                'colors' => ['Black', 'White'],
                'sizes' => ['255mm', '260mm'],
            ],
            [
                'name' => 'Boots Sugatti Phantom S0 100% Carbon',
                'slug' => 'boots-sugatti-phantom',
                'tagline' => 'Mulai seru dari langkah pertama.',
                'description' => 'Boots full 100% carbon ringan dan kaku untuk transfer tenaga maksimal saat sprint maupun jarak jauh.',
                'category' => 'Boots Inline Skate',
                'price' => 16850000,
                'image_path' => 'images/boots/sugatti-phantom.png',
                'colors' => ['Putih', 'Hitam', 'Pink'],
                'sizes' => ['255mm', '260mm', '270mm'],
            ],
            [
                'name' => 'Boots Sugatti Teana S3 50% Carbon',
                'slug' => 'boots-sugatti-teana',
                'tagline' => 'Classic look, smooth roll.',
                'description' => 'Boots 50% carbon dengan desain ergonomis untuk latihan rutin maupun kompetisi menengah.',
                'category' => 'Boots Inline Skate',
                'price' => 7162500,
                'image_path' => 'images/boots/sugatti-teana.png',
                'colors' => ['Biru', 'Hitam', 'Pink'],
                'sizes' => ['255mm', '260mm', '270mm'],
            ],
            // wheels
            [
                'name' => 'Junk Wheels Killer',
                'slug' => 'wheels-junk-killer',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'Killer Junk merupakan seri terbaru dari Junk Wheels USA. Memiliki hub atau bagian center yang lebih stiff dari Junk Wheels Road Reaper, dan bagian yang lebih di upgrade dari seri sebelumnya, agar memiliki rolling yang lebih cepat',
                'category' => 'Wheels Inline Skate',
                'price' => 5287500,
                'image_path' => 'images/wheels/junk-killer.png',
                'colors' => ['Firm', 'XFirm', 'XXFirm'],
                'sizes' => ['80mm', '90mm', '100mm', '110mm'],
            ],
            [
                'name' => 'Junk Wheels Road Reaper',
                'slug' => 'wheels-junk-roadreaper',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'Road Reaper Junk merupakan seri terbaru dari Junk Wheels USA. Memiliki hub atau bagian center yang lebih stiff dari Junk Wheels Road Reaper, dan bagian yang lebih di upgrade dari seri sebelumnya, agar memiliki rolling yang lebih cepat',
                'category' => 'Wheels Inline Skate',
                'price' => 5225000,
                'image_path' => 'images/wheels/junk-roadreaper.png',
                'colors' => ['Firm', 'XFirm', 'XXFirm'],
                'sizes' => ['80mm', '90mm', '100mm', '110mm'],
            ],
            [
                'name' => 'MPC Enigma',
                'slug' => 'wheels-mpc-enigma',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'Meet MPCs most advanced breakthrough, Enigma. Reimagined from the ground up, Enigma has been engineered with the latest technologies in wheel construction and polyurethane formulation. Enigma has been designed to meet the stringent requirements of the worlds elite skaters.',
                'category' => 'Wheels Inline Skate',
                'price' => 4350000,
                'image_path' => 'images/wheels/mpc-enigma.png',
                'colors' => ['Firm', 'XFirm', 'XXFirm'],
                'sizes' => ['80mm', '90mm', '100mm', '110mm']
            ],
            [
                'name' => 'MPC Black Magic',
                'slug' => 'wheels-mpc-blackmagic',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'MPC Black Magic adalah formulasi MPC terbaik yang pernah ada, yang menawarkan karakteristik grip, roll dan keausan yang sangat baik dalam Black Turbo hub yang lebih kaku. Tanpa toleransi cacat dan tuntutan untuk lebih unggul, Anda dapat mengandalkan MPC BlackMagic untuk performa yang sangat konsisten, di mana pun balapan berikutnya.',
                'category' => 'Wheels Inline Skate',
                'price' => 3287500,
                'image_path' => 'images/wheels/mpc-blackmagic.png',
                'colors' => ['Firm', 'XFirm', 'XXFirm'],
                'sizes' => ['80mm', '90mm', '100mm', '110mm']
            ],
            [
                'name' => 'Frame IS Pegasus Ultrasonic 4x110mm',
                'slug' => 'frame-pegasus-ultra',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'Frame Pegasus Ultrasonic untuk Speed Skate',
                'category' => 'Frames Inline Skate',
                'price' => 15600000,
                'image_path' => 'images/frames/frame-pegasus-ultra.png',
                'colors' => ['Ultra +', 'Ultra T', 'Ultra V'],
                'sizes' => ['', '', '', ''],
                'variant_prices' => [
                    'Ultra +' => 15600000,
                    'Ultra T' => 15600000,
                    'Ultra V' => 15600000,
                ]
            ],
            [
                'name' => 'Frame IS Pegasus Alumunium',
                'slug' => 'frame-pegasus-alu',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'Cocok digunakan untuk skater pemula yang baru beralih dari kelas standar ke kelas speed, atau pun untuk yang sudah mahir dan baru naik dari kelas standar pemula. Frame sangat ringan dan mudah untuk adaptasi. Bentuk frame ergonomis. Menjadi andalan beberapa atlet inline skate di Indonesia dan sudah terbukti dan teruji sesuai standar internasional. Original Made in Korea',
                'category' => 'Frames Inline Skate',
                'price' => 8412500,
                'image_path' => 'images/frames/frame-pegasus-alu.png',
                'colors' => ['Grey', 'Purple', 'Green', 'Dark Grey'],
                'sizes' => ['90mm-11inch', '100mm-12inch', '100mm-12.6inch', '100mm-12.8inch', '110mm-13inch', 'HILo-12.8inch double mounting'],
                'variant_prices' => [
                    '90mm-11inch' => 8412500,
                    '100mm-12inch' => 8725000,
                    '100mm-12.6inch' => 8725000,
                    '100mm-12.8inch' => 8725000,
                    '110mm-13inch' => 9037500,
                    'HILo-12.8inch double mounting' => 9037500,
                ]
            ],
            [
                'name' => 'Frame Sugatti GT-RX Light',
                'slug' => 'frame-sugatti-gtrx-light',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'GT-RX Lightweight: This design is suitable for athletes who like a light feeling. With theguarantee of the strength ofthe frames, it will not lose the ability to continue sliding dueto lightness and retain the ability to push.',
                'category' => 'Frames Inline Skate',
                'price' => 9975000,
                'image_path' => 'images/frames/frame-sugatti-gtrx-light.png',
                'colors' => ['Tech Pink', 'Light Green', 'Light Pink', 'Power Green', 'Power Silver', 'Tech Green', 'Power Pink'],
                'sizes' => ['100mm', '110mm', 'HILo 3x110 1x100'],
                'variant_prices' => [
                    '100mm' => 9975000,
                    '110mm' => 9975000,
                    'HILo 3x110 1x100' => 9975000,
                ]
            ],
            [
                'name' => 'Frame Canariam ZX Dual Plus',
                'slug' => 'frame-canariam-dual',
                'tagline' => 'Lebih cepat, tetap kontrol.',
                'description' => 'The Canariam ZX Dual Plus is a high-performance frame designed for speed skating. It features a dual mounting system that allows for both 3x110mm and 1x100mm wheel configurations, providing versatility for different skating styles and preferences. The frame is constructed from lightweight yet durable materials, ensuring optimal performance and stability during races.',
                'category' => 'Frames Inline Skate',
                'price' => 3725000,
                'image_path' => 'images/frames/frame-canariam-dual.png',
                'colors' => ['', '', '', '', '', '', ''],
                'sizes' => ['4x90/3x110', '4x100/3x125'],
                'variant_prices' => [
                    '4x90/3x110' => 3725000,
                    '4x100/3x125' => 3725000,
                ]
            ],

        ];
        foreach ($products as $index => $item) {
            $sizes = $item['sizes'] ?? ['Standard'];
            $colors = $item['colors'] ?? ['Standard'];
            $variantPrices = $item['variant_prices'] ?? [];
            unset($item['sizes'], $item['colors'], $item['variant_prices']);

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['is_active' => true],
            );

            $variantCounter = 1;
            foreach ($colors as $color) {
                foreach ($sizes as $size) {
                    $product->variants()->updateOrCreate(
                        ['sku' => sprintf('RD-%02d-%02d', $index + 1, $variantCounter)],
                        [
                            'size' => $size,
                            'color' => $color,
                            'price' => $variantPrices[$size] ?? null,
                            'stock' => 4 + ($variantCounter % 4),
                            'low_stock_threshold' => 3,
                        ],
                    );
                    $variantCounter++;
                }
            }
        }
    }
}
