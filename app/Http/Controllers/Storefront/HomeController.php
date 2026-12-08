<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\Catalog\CatalogService;

class HomeController extends Controller
{
    public function __invoke(CatalogService $catalog)
    {
        return view('storefront.home', ['featuredProducts' => $catalog->featured()]);
    }
}
