<x-layout>
    <x-slot:title>Ordini - Admin - MarketOS</x-slot:title>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
        <header class="bg-white border-b border-slate-200 dark:bg-slate-950 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Ordini</h1>
                        <p class="text-slate-600 dark:text-slate-300">Gestisci e traccia tutti gli ordini</p>
                    </div>
                    <a href="{{ route('admin.orders.export') }}"
                        class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Esporta CSV
                    </a>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-6 py-8">

            <!-- Status Filters -->
            <div class="mb-6 flex flex-wrap gap-2">
                @foreach(['all', 'pending', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
                    <button class="rounded-xl px-4 py-2 text-sm font-medium transition
                        @if($status === 'all') bg-slate-900 text-white dark:bg-white dark:text-slate-900
                        @else bg-white text-slate-600 border border-slate-200 hover:border-blue-500 hover:text-blue-600 dark:bg-slate-900 dark:border-slate-700 dark:text-slate-300 @endif">
                        {{ $status === 'all' ? 'Tutti' : ucfirst($status) }}
                    </button>
                @endforeach
            </div>

            <!-- Orders Table -->
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Cliente</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Prodotti</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Totale</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Stato</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Pagamento</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Data</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">AZ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($orders ?? \App\Models\Order::query()->latest()->take(0)->get() as $order)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                <td class="px-6 py-4 font-mono text-sm font-semibold text-slate-900 dark:text-white">
                                    #{{ $order->number ?? $order->id }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                                            {{ substr($order->user?->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-slate-900 dark:text-white">{{ $order->user?->name ?? 'Guest' }}</p>
                                            <p class="text-xs text-slate-500">{{ $order->user?->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                    {{ $order->items->count() }} {{ ($order->items->count() ?? 0) === 1 ? 'prodotto' : 'prodotti' }}
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-slate-900 dark:text-white">
                                    ${{ number_format($order->grand_total ?? 0, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    <select class="rounded-lg border-0 bg-transparent text-xs font-semibold px-2 py-1
                                        @if(($order->status ?? '') === 'completed') text-green-700 bg-green-100 dark:bg-green-900/40 dark:text-green-300
                                        @elseif(($order->status ?? '') === 'cancelled') text-red-700 bg-red-100 dark:bg-red-900/40 dark:text-red-300
                                        @elseif(($order->status ?? '') === 'shipped') text-blue-700 bg-blue-100 dark:bg-blue-900/40 dark:text-blue-300
                                        @else text-amber-700 bg-amber-100 dark:bg-amber-900/40 dark:text-amber-300
                                        @endif">
                                        <option value="pending" @selected(($order->status ?? '') === 'pending')>In attesa</option>
                                        <option value="processing" @selected(($order->status ?? '') === 'processing')>In lavorazione</option>
                                        <option value="shipped" @selected(($order->status ?? '') === 'shipped')>Spedito</option>
                                        <option value="completed" @selected(($order->status ?? '') === 'completed')>Completato</option>
                                        <option value="cancelled" @selected(($order->status ?? '') === 'cancelled')>Annullato</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium
                                        @if(($order->payment_status ?? '') === 'paid') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-400
                                        @else bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-400
                                        @endif
                                    ">
                                        {{ ($order->payment_status ?? 'unpaid') === 'paid' ? 'Pagato' : 'In sospeso' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                                    {{ $order->created_at?->format('d M Y') ?? '' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="rounded-lg p-2 text-slate-400 hover:text-blue-600 dark:hover:text-blue-400" title="Visualizza">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-16 text-center">
                                    <x-icons.shopping-bag class="mx-auto h-12 w-12 text-slate-300 dark:text-slate-700" />
                                    <p class="mt-3 text-slate-500">Nessun ordine trovato</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
