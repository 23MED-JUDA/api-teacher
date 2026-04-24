<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller {
    public function index() {
        // بنجيب كل المنتجات من القاعدة ونبعتها للفرونت أند
        return response()->json([
            'products' => Product::all()
        ]);
    }
}