<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $cartQuery = Cart::query()->with(['items.product.category']);

        if ($user) {
            $cartQuery->where('user_id', $user->id);
        } else {
            $sessionId = $request->session()->getId();
            $cartQuery->where('session_id', $sessionId);
        }

        $cart = $cartQuery->firstOr(function () use ($user, $request) {
            return Cart::create([
                'user_id' => $user?->id,
                'session_id' => $user ? null : $request->session()->getId(),
                'currency' => 'USD',
            ]);
        });

        return view('storefront.cart.index', ['cart' => $cart]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $user = Auth::user();
        $cartQuery = Cart::query();
        if ($user) {
            $cartQuery->where('user_id', $user->id);
        } else {
            $cartQuery->where('session_id', $request->session()->getId());
        }

        $cart = $cartQuery->first();
        if (! $cart) {
            $cart = Cart::create([
                'user_id' => $user?->id,
                'session_id' => $user ? null : $request->session()->getId(),
                'currency' => 'USD',
            ]);
        }

        $product = \App\Models\Product::findOrFail($validated['product_id']);

        $existingItem = $cart->items()
            ->where('product_id', $validated['product_id'])
            ->where('product_variant_id', $validated['product_variant_id'])
            ->first();

        if ($existingItem) {
            $existingItem->update(['quantity' => $existingItem->quantity + $validated['quantity']]);
        } else {
            $cart->items()->create([
                'product_id' => $validated['product_id'],
                'product_variant_id' => $validated['product_variant_id'],
                'quantity' => $validated['quantity'],
                'unit_price' => $product->price,
            ]);
        }

        return redirect()->back()->with('success', 'Prodotto aggiunto al carrello!');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $user = Auth::user();
        $userId = $user?->id;
        if (! $userId && $item->cart->user_id === null) {
            return redirect()->back()->with('error', 'Non autorizzato.');
        }

        if ($userId && $item->cart->user_id !== $userId) {
            return redirect()->back()->with('error', 'Non autorizzato.');
        }

        $item->update(['quantity' => $validated['quantity']]);

        return redirect()->back()->with('success', 'Carrello aggiornato!');
    }

    public function destroy(Request $request, CartItem $item): RedirectResponse
    {
        $user = Auth::user();
        $userId = $user?->id;
        if (! $userId && $item->cart->user_id === null) {
            return redirect()->back()->with('error', 'Non autorizzato.');
        }

        if ($userId && $item->cart->user_id !== $userId) {
            return redirect()->back()->with('error', 'Non autorizzato.');
        }

        $item->delete();

        return redirect()->back()->with('success', 'Prodotto rimosso dal carrello!');
    }
}
