<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'revenue' => Order::query()->sum('grand_total'),
                'orders' => Order::query()->count(),
                'products' => Product::query()->count(),
                'users' => User::query()->count(),
            ],
        ]);
    }
}
