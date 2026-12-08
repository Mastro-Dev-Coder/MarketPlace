<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Services\Checkout\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $cartQuery = Cart::query()->with(['items.product.category']);

        if ($user) {
            $cartQuery->where('user_id', $user->id);
        } else {
            $cartQuery->where('session_id', $request->session()->getId());
        }

        $cart = $cartQuery->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Il carrello è vuoto.');
        }

        return view('storefront.checkout.index', ['cart' => $cart]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'string', 'in:stripe,paypal,bank'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'accepted_terms' => ['accepted'],
        ]);

        $user = Auth::user();

        $cartQuery = Cart::query()->with(['items.product.category', 'items.product']);
        if ($user) {
            $cartQuery->where('user_id', $user->id);
        } else {
            $cartQuery->where('session_id', $request->session()->getId());
        }

        $cart = $cartQuery->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Il carrello è vuoto.');
        }

        $payload = $validator->validated();
        $billingAddress = [
            'name' => $payload['name'] . ' ' . $payload['surname'],
            'line_1' => $payload['address_line_1'],
            'line_2' => $payload['address_line_2'] ?? null,
            'city' => $payload['city'],
            'province' => $payload['province'],
            'postal_code' => $payload['postal_code'],
            'country' => $payload['country'],
            'phone' => $payload['phone'],
            'email' => $payload['email'],
        ];

        $shippingAddress = $billingAddress;

        $checkoutService = new CheckoutService();
        $order = $checkoutService->placeOrder($cart, [
            'billing_address' => $billingAddress,
            'shipping_address' => $shippingAddress,
            'payment_method' => $payload['payment_method'],
            'notes' => $payload['notes'] ?? null,
        ]);

        return redirect()->route('checkout.success', $order)->with('success', 'Ordine creato con successo!');
    }
}
