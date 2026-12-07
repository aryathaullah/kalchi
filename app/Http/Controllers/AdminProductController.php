<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    // Pesan error custom (bahasa Indonesia), dipakai di store() & update()
    // Format: 'nama_field.nama_rule' => 'pesan'
    private $messages = [
        'name.required'        => 'Nama produk wajib diisi.',
        'name.max'             => 'Nama produk maksimal 150 karakter.',
        'name.unique'          => 'Nama produk sudah dipakai, gunakan nama lain.',
        'category_id.required' => 'Kategori wajib dipilih.',
        'category_id.exists'   => 'Kategori tidak valid.',
        'tagline.max'          => 'Tagline maksimal 255 karakter.',
        'description.required' => 'Deskripsi wajib diisi.',
        'price.required'       => 'Harga wajib diisi.',
        'price.numeric'        => 'Harga harus berupa angka.',
        'price.min'            => 'Harga tidak boleh kurang dari 0.',
        'image.image'          => 'File harus berupa gambar (jpg, png, dll).',
        'image.max'            => 'Ukuran gambar maksimal 2 MB.',
    ];

    // Halaman daftar produk (Kelola Produk)
    public function index(Request $request){
        // Ambil kata kunci dari URL, contoh: /admin/products?search=kal
        $search = $request->query('search', '');

        $products = Product::with('category')                 // Eager Loading (cegah N+1)
            ->where('name', 'like', '%' . $search . '%')        // Search: nama mengandung kata kunci
            ->latest()
            ->paginate(5)                                       // 5 produk per halaman (?page=2, dst)
            ->withQueryString();                                // kata kunci ikut terbawa saat pindah halaman

        return view('admin.products.index', [
            'products' => $products,
        ]);
    }

    // Halaman form tambah produk
    public function create(){
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(), // untuk dropdown kategori
        ]);
    }

    // Simpan produk baru ke database
    public function store(Request $request){
        // 1. Validasi dulu. Kalau gagal, Laravel otomatis kembali ke form + pesan error
        $data = $request->validate([
            'name'        => 'required|string|max:150|unique:products,name',
            'category_id' => 'required|exists:categories,id', // id harus ada di tabel categories
            'tagline'     => 'nullable|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:2048',
        ], $this->messages);

        // 2. Kalau ada gambar: simpan ke storage/app/public/products, path-nya disimpan ke database
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // 3. Simpan hanya data yang sudah lolos validasi ($data)
        Product::create($data);

        return redirect('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Halaman form edit (data lama sudah terisi)
    public function edit(Product $product){
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // Simpan perubahan produk
    public function update(Request $request, Product $product){
        $data = $request->validate([
            // unique:products,name,{id} = nama boleh sama dengan produk ini sendiri
            'name'        => 'required|string|max:150|unique:products,name,' . $product->id,
            'category_id' => 'required|exists:categories,id', // id harus ada di tabel categories
            'tagline'     => 'nullable|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:2048',
        ], $this->messages);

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
