<?php

namespace App\Services\Catalog;

use App\Repositories\ProductRepository;

class CatalogService
{
    public function __construct(private readonly ProductRepository $products) {}

    public function storefrontProducts(array $filters = [])
    {
        return $this->products->paginated($filters);
    }

    public function featured()
    {
        return $this->products->featured();
    }
}
