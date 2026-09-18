<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['images', 'brand', 'categories'])
            ->where('is_active', true);

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('categories', fn($q) => $q->where('categories.id', $request->category));
        }

        // Brand filter
        if ($request->filled('brands')) {
            $query->whereIn('brand_id', (array) $request->brands);
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort
        match ($request->get('sort', 'featured')) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest'     => $query->latest(),
            'featured'   => $query->orderBy('is_featured', 'desc')->latest(),
            default      => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::withCount(['products' => fn($q) => $q->where('is_active', true)])->get();
        $brands     = Brand::withCount(['products' => fn($q) => $q->where('is_active', true)])->get();

        return Inertia::render('customer/products/index', [
            'products'   => $products,
            'categories' => $categories,
            'brands'     => $brands,
            'filters'    => $request->only(['search', 'category', 'brands', 'min_price', 'max_price', 'sort']),
        ]);
    }

    public function create()   {}
    public function store(Request $request) {}
    public function show(product $products) {}
    public function edit(product $products) {}
    public function update(Request $request, product $products) {}
    public function destroy(product $products) {}
}
