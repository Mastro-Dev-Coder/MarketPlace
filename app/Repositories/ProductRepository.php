<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class ProductRepository
{
    public function paginated(array $filters = []): LengthAwarePaginator
    {
        if (! Schema::hasTable('products')) {
            return new Paginator([], 0, 12);
        }

        return Product::query()
            ->with(['category', 'brand', 'images'])
            ->when($filters['search'] ?? null, fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->when($filters['category'] ?? null, fn ($q, $category) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->where('status', 'active')
            ->latest()
            ->paginate(12)
            ->withQueryString();
    }

    public function featured(int $limit = 8): Collection
    {
        if (! Schema::hasTable('products')) {
            return collect();
        }

        return Product::query()->with('images')->where('status', 'active')->where('is_featured', true)->take($limit)->get();
    }
}
