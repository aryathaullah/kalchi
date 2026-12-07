<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder{
    public function run(): void{

        // Salin foto awal dari public/image/products ke storage/app/public/products
        // supaya semua gambar produk (awal & hasil upload) ada di tempat yang sama
        foreach (['Kalchi_Kimchi.jpeg', 'Kalchi_Slushie.jpeg', 'Kalchi_Slice.jpeg'] as $file) {
            Storage::disk('public')->put('products/' . $file, file_get_contents(public_path('image/products/' . $file)));
        }

        // Ambil kategori dari tabel categories (diisi CategorySeeder)
        $savoury    = Category::where('name', 'Savoury')->first();
        $refreshing = Category::where('name', 'Refreshing')->first();
        $freshCut   = Category::where('name', 'Fresh Cut')->first();

        // updateOrCreate(cari berdasarkan nama, data yang diisi)
        Product::updateOrCreate(['name' => 'Kal-Chi'], [
            'category_id' => $savoury->id,
            'tagline' => 'Taste of Korean Flavour',
            'description' => 'Kimchi berbahan kulit semangka dengan cita rasa Korea. Pilihan unik untuk melengkapi makananmu.',
            'image' => 'products/Kalchi_Kimchi.jpeg',
            'price' => 25000,
        ]);

        Product::updateOrCreate(['name' => 'Kal-Shi'], [
            'category_id' => $refreshing->id,
            'tagline' => 'Slushy Cool Down Your Cravings',
            'description' => 'Watermelon slushy yang segar untuk menemani waktu santai, kuliah, atau jalan bareng teman.',
            'image' => 'products/Kalchi_Slushie.jpeg',
            'price' => 15000,
        ]);

        Product::updateOrCreate(['name' => 'Fresh Watermelon'], [
            'category_id' => $freshCut->id,
            'tagline' => 'Sweet, Juicy & Refreshing',
            'description' => 'Potongan semangka segar yang praktis untuk jadi camilan kapan saja.',
            'image' => 'products/Kalchi_Slice.jpeg',
            'price' => 10000,
        ]);
    }
}
