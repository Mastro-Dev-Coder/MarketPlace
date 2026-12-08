<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $orders = Order::query()
            ->with('user', 'items')
            ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product', 'items.product.category');
        return view('admin.orders.show', compact('order'));
    }

    public function store(Request $request) { abort(405); }
    public function edit(Order $order) { abort(405); }
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,completed,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Stato ordine aggiornato!');
    }
    public function destroy(Request $request, Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Ordine eliminato!');
    }
}
