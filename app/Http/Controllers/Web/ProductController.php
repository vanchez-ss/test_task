<?php

namespace App\Http\Controllers\Web;

use App\Models\Product;
use App\Http\Controllers\Controller;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Products/Index');
    }

    public function show($id)
    {
        return Inertia::render('Products/Show', [
            'product' => Product::with('category')->findOrFail($id)
        ]);
    }
}