<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\Analytics;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'string', 'max:100'],
            'min' => ['nullable', 'numeric', 'min:0'],
            'max' => ['nullable', 'numeric', 'min:0'],
            'orden' => ['nullable', 'in:novedades,precio_asc,precio_desc,nombre'],
        ]);

        $products = Product::active()
            ->with('category')
            ->filter($filters)
            ->sortBy($filters['orden'] ?? null)
            ->paginate(9)
            ->withQueryString();

        $searching = filled($filters['q'] ?? null) || filled($filters['categoria'] ?? null)
            || filled($filters['min'] ?? null) || filled($filters['max'] ?? null);

        Analytics::track(
            $searching ? Analytics::PRODUCT_SEARCHED : Analytics::PRODUCT_LISTED,
            null,
            ['filters' => array_filter($filters, fn ($v) => filled($v)), 'results' => $products->total(), 'page' => $products->currentPage()],
        );

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->active, 404);

        $product->load('category');

        Analytics::track(Analytics::PRODUCT_VIEWED, $product->id, ['name' => $product->name]);

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}
