<x-layout>
    <x-slot:title>Carrello - MarketOS</x-slot:title>

    <div class="bg-white py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6">

            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Carrello</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-300">
                {{ $cart?->items?->count() ?? 0 }} {{ str_contains(($cart?->items?->count() ?? 0), '1') ? 'prodotto' : 'prodotti' }} nel carrello
            </p>

            <div class="mt-10 grid gap-10 lg:grid-cols-[1fr_400px]">
                <!-- Cart Items -->
                <div class="space-y-4">
                    @if(($cart->items->count() ?? 0) > 0)
                        @foreach($cart->items as $item)
                            <div class="flex gap-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
                                <div class="flex h-28 w-28 shrink-0 items-center justify-center rounded-2xl bg-slate-100 dark:bg-slate-800">
                                    <x-icons.package class="h-10 w-10 text-slate-300 dark:text-slate-700" />
                                </div>
                                <div class="flex flex-1 flex-col justify-between">
                                    <div>
                                        <div class="flex items-start justify-between">
                                            <div>
                                                @if($item->product?->category ?? false)
                                                    <p class="text-xs font-medium text-slate-500">
                                                        {{ $item->product->category->name }}
                                                    </p>
                                                @endif
                                                <h3 class="font-semibold text-slate-900 dark:text-white">
                                                    {{ $item->product?->name ?? 'Prodotto' }}
                                                </h3>
                                            </div>
                                            <form method="POST" action="{{ route('cart.destroy', $item->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-xl p-2 text-slate-400 transition hover:text-red-500">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center rounded-xl border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-800">
                                            <form method="POST" action="{{ route('cart.update', $item->id) }}" class="flex items-center">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}"
                                                    class="px-3 py-2 text-slate-600 transition hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-700 {{ $item->quantity <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>
                                                <span class="px-3 py-2 text-sm font-semibold text-slate-900 dark:text-white">{{ $item->quantity }}</span>
                                                <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                                    class="px-3 py-2 text-slate-600 transition hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-700">+</button>
                                            </form>
                                        </div>
                                        <span class="text-lg font-bold text-slate-900 dark:text-white">
                                            ${{ number_format($item->unit_price * $item->quantity, 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-16 text-center dark:border-slate-700 dark:bg-slate-900">
                            <x-icons.cart class="mx-auto h-16 w-16 text-slate-300 dark:text-slate-700" />
                            <h3 class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">Il tuo carrello è vuoto</h3>
                            <p class="mt-2 text-slate-500">Aggiungi dei prodotti per iniziare</p>
                            <a href="{{ route('shop.index') }}" class="mt-6 inline-block rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                                Esplora il Negozio
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Summary -->
                @if(($cart->items->count() ?? 0) > 0)
                    <div class="h-fit space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Riepilogo</h2>

                        @php
                            $subtotal = $cart->items->sum(fn($item) => $item->unit_price * $item->quantity);
                            $shipping = $subtotal >= 99 ? 0 : 12;
                            $tax = round($subtotal * 0.08, 2);
                            $total = $subtotal + $shipping + $tax;
                        @endphp

                        <div class="space-y-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Subtotale</span>
                                <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Spedizione</span>
                                <span class="font-semibold @if($shipping === 0) text-green-600 dark:text-green-400 @else text-slate-900 dark:text-white @endif">
                                    @if($shipping === 0)
                                        Gratuita
                                    @else
                                        ${{ number_format($shipping, 2) }}
                                    @endif
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">IVA (8%)</span>
                                <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($tax, 2) }}</span>
                            </div>
                        </div>

                        @if($subtotal > 0 && $subtotal < 99)
                            <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-900/50 dark:bg-blue-950/30">
                                <p class="text-sm text-blue-700 dark:text-blue-300">
                                    <x-icons.sparkles class="mr-1 inline h-4 w-4" />
                                    Aggiungi ${{ number_format(99 - $subtotal, 2) }} per ottenere la <strong>spedizione gratuita</strong>
                                </p>
                            </div>
                        @endif

                        <div class="border-t border-slate-200 pt-4 dark:border-slate-700">
                            <div class="flex items-center justify-between">
                                <span class="text-lg font-bold text-slate-900 dark:text-white">Totale</span>
                                <span class="text-2xl font-bold text-slate-900 dark:text-white">${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="flex w-full items-center justify-center gap-2 rounded-2xl bg-blue-600 px-8 py-4 font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-700">
                            Vai al Checkout
                            <x-icons.arrow-right class="h-5 w-5" />
                        </a>

                        <a href="{{ route('shop.index') }}" class="block text-center text-sm font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400">
                            Continua Shopping
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>
