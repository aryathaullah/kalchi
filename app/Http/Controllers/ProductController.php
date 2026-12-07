<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        return view('pages.product', [
            'title' => 'Product | Kal-Chi',
            // with('category') = Eager Loading (cegah N+1)
            'products' => Product::with('category')->get(),
        ]);
    }
}