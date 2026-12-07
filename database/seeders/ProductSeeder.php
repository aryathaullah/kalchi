<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder{
    public function run(): void{

        // Salin foto awal dari public/image/products ke storage/app/public/products
        // supaya semua gambar produk (awal & hasil upload) ada di tempat yang sama
        foreach (['Kalchi_Kimchi.jpeg', 'Kalchi_Slushie.jpeg', 'Kalchi_Slice.jpeg'] as $file) {
            Storage::disk('public')->put('products/' . $file, file_get_contents(public_path('image/products/' . $file)));
        }

        Product::updateOrCreate([
            'name' => 'Kal-Chi',
            'category' => 'Savoury',
            'tagline' => 'Taste of Korean Flavour',
            'description' => 'Kimchi berbahan kulit semangka dengan cita rasa Korea. Pilihan unik untuk melengkapi makananmu.',
            'image' => 'products/Kalchi_Kimchi.jpeg',
        ]);

        Product::updateOrCreate([
            'name' => 'Kal-Shi',
            'category' => 'Refreshing',
            'tagline' => 'Slushy Cool Down Your Cravings',
            'description' => 'Watermelon slushy yang segar untuk menemani waktu santai, kuliah, atau jalan bareng teman.',
            'image' => 'products/Kalchi_Slushie.jpeg',
        ]);

        Product::updateOrCreate([
            'name' => 'Fresh Watermelon',
            'category' => 'Fresh Cut',
            'tagline' => 'Sweet, Juicy & Refreshing',
            'description' => 'Potongan semangka segar yang praktis untuk jadi camilan kapan saja.',
            'image' => 'products/Kalchi_Slice.jpeg',
        ]);
    }
}