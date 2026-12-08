<x-layout>
    <x-slot:title>I Miei Ordini - MarketOS</x-slot:title>

    <div class="bg-white py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6">

            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">I Miei Ordini</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-300">Storico e tracciamento dei tuoi ordini</p>

            <div class="mt-10">
                @php $orders = Auth::user()?->orders ?? collect(); @endphp
                @if($orders->count() > 0)
                    <div class="space-y-4">
                        @foreach($orders as $order)
                            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                                <div class="flex flex-wrap items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                                            <x-icons.package class="h-6 w-6" />
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900 dark:text-white">
                                                Ordine #{{ $order->number ?? $order->id }}
                                            </p>
                                            <p class="text-sm text-slate-500">
                                                {{ $order->created_at?->format('d M Y, H:i') ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                            @if(($order->status ?? '') === 'completed') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-400
                                            @elseif(($order->status ?? '') === 'pending') bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-400
                                            @elseif(($order->status ?? '') === 'shipped') bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-400
                                            @elseif(($order->status ?? '') === 'cancelled') bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-400
                                            @else bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300
                                            @endif
                                        ">
                                            {{ ucfirst($order->status ?? 'pending') }}
                                        </span>
                                        <span class="text-lg font-bold text-slate-900 dark:text-white">
                                            ${{ number_format($order->grand_total ?? 0, 2) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-4 border-t border-slate-200 pt-4 dark:border-slate-800">
                                    <div class="space-y-3">
                                        @foreach($order->items->take(3) as $item)
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-800">
                                                    <x-icons.package class="h-5 w-5 text-slate-400" />
                                                </div>
                                                <p class="flex-1 text-sm text-slate-700 dark:text-slate-300">
                                                    {{ $item->product_name }}
                                                </p>
                                                <p class="text-xs text-slate-500">x{{ $item->quantity }}</p>
                                                <p class="text-sm font-semibold text-slate-900 dark:text-white">
                                                    ${{ number_format(($item->unit_price ?? 0) * ($item->quantity ?? 1), 2) }}
                                                </p>
                                            </div>
                                        @endforeach
                                        @if($order->items->count() > 3)
                                            <p class="text-sm text-slate-500">+{{ $order->items->count() - 3 }} altri prodotti</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center gap-4 pt-4 border-t border-slate-200 dark:border-slate-800">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold
                                        @if(($order->payment_status ?? '') === 'paid') bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400
                                        @else bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400
                                        @endif
                                    ">
                                        @if(($order->payment_status ?? '') === 'paid')
                                            <x-icons.check-circle class="h-3.5 w-3.5" />
                                            Pagato
                                        @else
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="10" cy="10" r="8" stroke-width="2" /></svg>
                                            In sospeso
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-16 text-center dark:border-slate-700 dark:bg-slate-900">
                        <x-icons.shopping-bag class="mx-auto h-16 w-16 text-slate-300" />
                        <h3 class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">Nessun ordine ancora</h3>
                        <p class="mt-2 text-slate-500">I tuoi ordini appariranno qui quando inizi a fare shopping</p>
                        <a href="{{ route('shop.index') }}" class="mt-6 inline-block rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">
                            Inizia Shopping
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>
