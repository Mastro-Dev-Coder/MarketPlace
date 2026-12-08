<x-layout>
    <x-slot:title>Checkout - MarketOS</x-slot:title>

    <div class="bg-white py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Checkout</h1>
            <div class="mt-2 flex items-center gap-2 text-sm text-slate-500">
                <span class="text-blue-600 dark:text-blue-400 font-medium">1. Informazioni</span>
                <span>→</span>
                <span class="text-slate-300 dark:text-slate-600">2. Spedizione</span>
                <span>→</span>
                <span class="text-slate-300 dark:text-slate-600">3. Pagamento</span>
            </div>

            <form method="POST" action="{{ route('checkout.store') }}" class="mt-10 grid gap-10 lg:grid-cols-[1fr_420px]">
                @csrf
                <div class="space-y-6">
                    <!-- Contact Info -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Informazioni di Contatto</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Nome</label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Cognome</label>
                                <input type="text" name="surname" value="{{ old('surname') }}"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Telefono</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Indirizzo di Spedizione</h2>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Indirizzo</label>
                            <input type="text" name="address_line_1" value="{{ old('address_line_1') }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Indirizzo 2 (opzionale)</label>
                            <input type="text" name="address_line_2" value="{{ old('address_line_2') }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div class="mt-4 grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Città</label>
                                <input type="text" name="city" value="{{ old('city') }}"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Provincia</label>
                                <input type="text" name="province" value="{{ old('province') }}"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">CAP</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Metodo di Pagamento</h2>
                        <div class="mt-4 space-y-3">
                            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border-2 border-blue-500 bg-blue-50 px-5 py-4 dark:bg-blue-950/30">
                                <input type="radio" name="payment_method" value="stripe" checked
                                    class="text-blue-600 focus:ring-blue-500">
                                <div class="flex-1">
                                    <p class="font-semibold text-slate-900 dark:text-white">Carta di credito</p>
                                    <p class="text-xs text-slate-500">Visa, Mastercard, Amex</p>
                                </div>
                                <x-icons.shield class="h-6 w-6 text-slate-300" />
                            </label>
                            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-slate-200 bg-white px-5 py-4 transition hover:border-blue-300 dark:border-slate-700 dark:bg-slate-900">
                                <input type="radio" name="payment_method" value="paypal"
                                    class="text-blue-600 focus:ring-blue-500">
                                <div class="flex-1">
                                    <p class="font-semibold text-slate-900 dark:text-white">Paypal</p>
                                    <p class="text-xs text-slate-500">Paga con il tuo account PayPal</p>
                                </div>
                            </label>
                            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-slate-200 bg-white px-5 py-4 transition hover:border-blue-300 dark:border-slate-700 dark:bg-slate-900">
                                <input type="radio" name="payment_method" value="bank"
                                    class="text-blue-600 focus:ring-blue-500">
                                <div class="flex-1">
                                    <p class="font-semibold text-slate-900 dark:text-white">Bonifico bancario</p>
                                    <p class="text-xs text-slate-500">Paga direttamente in banca</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Note sull'ordine</h2>
                        <textarea name="notes" rows="3"
                            class="mt-4 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            placeholder="Note opzionali per il tuo ordine...">{{ old('notes') }}</textarea>
                    </div>

                    @if($errors->any())
                        <div class="rounded-2xl border border-red-200 bg-red-50 p-4 dark:border-red-800/50 dark:bg-red-950/50">
                            <div class="flex items-start gap-3">
                                <x-icons.alert-circle class="h-5 w-5 text-red-500" />
                                <p class="text-sm font-medium text-red-700 dark:text-red-400">{{ $errors->first() }}</p>
                            </div>
                        </div>
                    @endif

                    <button type="submit"
                        class="w-full rounded-2xl bg-blue-600 py-4 font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-700">
                        Completa l'Ordine — ${{ number_format($total ?? 0, 2) }}
                    </button>
                </div>

                <!-- Summary Sidebar -->
                <div class="h-fit space-y-6">
                    @php
                        $items = $cart?->items ?? collect();
                        $sub = $items->sum(fn($item) => $item->unit_price * $item->quantity);
                        $ship = ($sub ?? 0) >= 99 ? 0 : 12;
                        $tax = round(($sub ?? 0) * 0.08, 2);
                        $grand = ($sub ?? 0) + $ship + $tax;
                    @endphp
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Riepilogo Ordine</h2>
                        <div class="mt-4 space-y-3">
                            @foreach($items as $item)
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-800">
                                            <x-icons.package class="h-5 w-5 text-slate-400" />
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-slate-900 dark:text-white">{{ $item->product?->name ?? 'Prodotto' }}</p>
                                            <p class="text-xs text-slate-500">Qty: {{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white shrink-0">
                                        ${{ number_format($item->unit_price * $item->quantity, 2) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 space-y-2 border-t border-slate-200 pt-4 dark:border-slate-700">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Subtotale</span>
                                <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($sub, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Spedizione</span>
                                <span class="font-semibold @if($ship === 0) text-green-600 dark:text-green-400 @else text-slate-900 dark:text-white @endif">
                                    @if($ship === 0) Gratuita @else ${{ number_format($ship, 2) }} @endif
                                </span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">IVA</span>
                                <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($tax, 2) }}</span>
                            </div>
                        </div>
                        <div class="mt-3 flex justify-between border-t border-slate-200 pt-3 dark:border-slate-700">
                            <span class="font-bold text-slate-900 dark:text-white">Totale</span>
                            <span class="font-bold text-xl text-slate-900 dark:text-white">${{ number_format($grand, 2) }}</span>
                        </div>
                    </div>

                    <!-- Trust badges -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex flex-col items-center gap-1 rounded-2xl border border-slate-200 p-4 text-center dark:border-slate-800 dark:bg-slate-900">
                            <x-icons.shield class="h-6 w-6 text-blue-600" />
                            <span class="text-xs font-medium text-slate-600 dark:text-slate-300">Pagamento sicuro</span>
                        </div>
                        <div class="flex flex-col items-center gap-1 rounded-2xl border border-slate-200 p-4 text-center dark:border-slate-800 dark:bg-slate-900">
                            <x-icons.truck class="h-6 w-6 text-blue-600" />
                            <span class="text-xs font-medium text-slate-600 dark:text-slate-300">Monitoraggio</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layout>
