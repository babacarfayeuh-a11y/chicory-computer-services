<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->latest()
            ->limit(6)
            ->get();

        $categories = Product::query()
            ->where('is_active', true)
            ->distinct()
            ->pluck('category');

        return view('home', compact('featuredProducts', 'categories'));
    }

    public function products(Request $request): View
    {
        $query = Product::query()->where('is_active', true);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('specifications', 'like', "%{$search}%");
            });
        }

        if ($category = trim((string) $request->query('category', ''))) {
            $query->where('category', $category);
        }

        $products = $query->orderByDesc('is_featured')->latest()->paginate(12)->withQueryString();
        $categories = Product::query()->where('is_active', true)->distinct()->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    public function showProduct(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $relatedProducts = Product::query()
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
