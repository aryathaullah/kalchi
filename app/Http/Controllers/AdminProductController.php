<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    // Halaman daftar produk (Kelola Produk)
    public function index(){
        return view('admin.products.index', [
            'products' => Product::latest()->get(),
        ]);
    }

    // Halaman form tambah produk
    public function create(){
        return view('admin.products.create');
    }

    // Simpan produk baru ke database
    public function store(Request $request){
        // File yang diupload harus gambar (jpg, png, dll) dan maksimal 2 MB
        $request->validate([
            'image' => 'nullable|image|max:2048',
        ]);

        // Ambil data dari form (kolom harus ada di $fillable)
        $data = $request->only(['name', 'category', 'tagline', 'description']);

        // Kalau ada gambar: simpan ke storage/app/public/products, path-nya disimpan ke database
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Halaman form edit (data lama sudah terisi)
    public function edit(Product $product){
        return view('admin.products.edit', [
            'product' => $product,
        ]);
    }

    // Simpan perubahan produk
    public function update(Request $request, Product $product){
        $request->validate([
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'category', 'tagline', 'description']);

        // Kalau upload gambar baru: hapus gambar lama, lalu simpan gambar baru
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect('/admin/products')->with('success', 'Produk berhasil diubah.');
    }

    // Hapus produk
    // Product $product = Route Model Binding (sama seperti Product::findOrFail($id))
    public function destroy(Product $product){
        // Hapus file gambarnya dulu dari storage
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
