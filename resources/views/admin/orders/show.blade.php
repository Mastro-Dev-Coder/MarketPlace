<x-layout>
    <x-slot:title>Ordine #{{ $order->number ?? $order->id }} - Admin - MarketOS</x-slot:title>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
        <header class="bg-white border-b border-slate-200 dark:bg-slate-950 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.orders.index') }}" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                                Ordine #{{ $order->number ?? $order->id }}
                            </h1>
                            <p class="text-slate-600 dark:text-slate-300">
                                {{ $order->created_at?->format('d M Y, H:i') ?? '' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex rounded-full px-3 py-1.5 text-sm font-semibold
                            @if(($order->status ?? '') === 'completed') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-400
                            @elseif(($order->status ?? '') === 'cancelled') bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-400
                            @elseif(($order->status ?? '') === 'shipped') bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-400
                            @else bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-400
                            @endif">
                            {{ ucfirst($order->status ?? 'pending') }}
                        </span>
                        <span class="inline-flex rounded-full px-3 py-1.5 text-sm font-semibold
                            @if(($order->payment_status ?? '') === 'paid') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-400
                            @else bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-400
                            @endif
                        ">
                            Pagamento: {{ ($order->payment_status ?? 'unpaid') === 'paid' ? 'Pagato' : 'In sospeso' }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Order Items -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="reounded-3xl border border-slate-200 bg-white overflow-hidden shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div class="border-b border-slate-200 px-6 py-4 dark:border-slate-800">
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Prodotti dell'Ordine</h2>
                        </div>
                        <div class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse($order->items as $item)
                                <div class="flex items-center gap-4 px-6 py-4">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800">
                                        <x-icons.package class="h-7 w-7 text-slate-400" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $item->product_name }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->sku ?? '' }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-sm font-semibold text-slate-900 dark:text-white">${{ number_format($item->line_total ?? ($item->unit_price * $item->quantity), 2) }}</p>
                                        <p class="text-xs text-slate-500">Qty: {{ $item->quantity }} × ${{ number_format($item->unit_price, 2) }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="px-6 py-8 text-center text-slate-500">Nessun prodotto</div>
                            @endforelse
                        </div>
                    </div>

                    @if(!empty($order->notes ?? null))
                        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Note</h2>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Customer -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Cliente</h2>
                        <div class="mt-4 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 font-bold text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                                {{ substr($order->user?->name ?? 'G', 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $order->user?->name ?? 'Guest' }}</p>
                                <p class="text-xs text-slate-500">{{ $order->user?->email ?? '' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Riepilogo</h2>
                        <div class="mt-4 space-y-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Subtotale</span>
                                <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($order->subtotal ?? 0, 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Sconto</span>
                                <span class="font-semibold text-slate-900 dark:text-white">- ${{ number_format($order->discount_total ?? 0, 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">Spedizione</span>
                                <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($order->shipping_total ?? 0, 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-slate-600 dark:text-slate-300">IVA</span>
                                <span class="font-semibold text-slate-900 dark:text-white">${{ number_format($order->tax_total ?? 0, 2) }}</span>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-200 pt-4 dark:border-slate-700">
                            <span class="font-bold text-slate-900 dark:text-white">Totale</span>
                            <span class="text-xl font-bold text-slate-900 dark:text-white">${{ number_format($order->grand_total ?? 0, 2) }}</span>
                        </div>
                    </div>

                    <!-- Addresses -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Indirizzi</h2>
                        @php
                            $billing = is_array($order->billing_address ?? null) ? $order->billing_address : [];
                            $shipping = is_array($order->shipping_address ?? null) ? $order->shipping_address : [];
                        @endphp
                        @if($billing)
                            <div class="mt-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">Fatturazione</p>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                    {{ $billing['name'] ?? '' }}<br>
                                    {{ $billing['line_1'] ?? '' }}<br>
                                    @if($billing['line_2'] ?? false){{ $billing['line_2'] }}<br>@endif
                                    {{ $billing['city'] ?? '' }}, {{ $billing['postal_code'] ?? '' }}<br>
                                    {{ $billing['country'] ?? '' }}
                                </p>
                            </div>
                        @endif
                        @if($shipping)
                            <div class="mt-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Spedizione</p>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                    {{ $shipping['name'] ?? '' }}<br>
                                    {{ $shipping['line_1'] ?? '' }}<br>
                                    @if($shipping['line_2'] ?? false){{ $shipping['line_2'] }}<br>@endif
                                    {{ $shipping['city'] ?? '' }}, {{ $shipping['postal_code'] ?? '' }}<br>
                                    {{ $shipping['country'] ?? '' }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
