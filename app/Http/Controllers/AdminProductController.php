<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request){
    
        $search = $request->query('search', '');

        $products = Product::with('category')->where('name', 'like', '%' . $search . '%')->latest()->paginate(5)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
        ]);
    }

    public function create(){
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request){
        $data = $request->validate([
            'name'        => 'required|string|max:150|unique:products,name',
            'category_id' => 'required|exists:categories,id',
            'tagline'     => 'nullable|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product){
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product){
        $data = $request->validate([
            'name'        => 'required|string|max:150|unique:products,name,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'tagline'     => 'nullable|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect('/admin/products')->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Product $product){
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
