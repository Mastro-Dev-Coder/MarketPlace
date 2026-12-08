<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\Catalog\CatalogService;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request, CatalogService $catalog)
    {
        return view('storefront.shop.index', [
            'products' => $catalog->storefrontProducts($request->only(['search', 'category'])),
            'categories' => Category::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Request $request, CatalogService $catalog, string $productSlug)
    {
        $product = \App\Models\Product::query()
            ->with(['category', 'brand', 'images', 'reviews'])
            ->where('slug', $productSlug)
            ->where('status', 'active')
            ->firstOrFail();

        $featuredProducts = $catalog->featured(4)
            ->where('id', '!=', $product->id)
            ->take(4);

        return view('storefront.products.show', compact('product', 'featuredProducts'));
    }
}
