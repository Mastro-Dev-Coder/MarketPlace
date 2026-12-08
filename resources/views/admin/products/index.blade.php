<x-layout>
    <x-slot:title>Prodotti - Admin - MarketOS</x-slot:title>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
        <header class="bg-white border-b border-slate-200 dark:bg-slate-950 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Prodotti</h1>
                        <p class="text-slate-600 dark:text-slate-300">Gestisci il catalogo prodotti del tuo store</p>
                    </div>
                    <a href="{{ route('admin.products.create') }}"
                        class="flex items-center gap-2 rounded-2xl bg-blue-600 px-5 py-2.5 font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Nuovo Prodotto
                    </a>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-6 py-8">
            <!-- Filters -->
            <div class="mb-6 flex flex-wrap items-center gap-3">
                <div class="relative flex-1 min-w-[240px]">
                    <x-icons.search class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                    <input type="text" placeholder="Cerca prodotti..." class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <select class="appearance-none rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium pr-10 dark:border-slate-700 dark:bg-slate-900 dark:text-white" style="background-image: none;">
                    Tutte le categorie
                </select>
                <select class="appearance-none rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium pr-10 dark:border-slate-700 dark:bg-slate-900 dark:text-white" style="background-image: none;">
                    Tutti gli stati
                </select>
            </div>

            <!-- Products Table -->
            <div class="reounded-3xl border border-slate-200 bg-white overflow-hidden shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-800/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Prodotto</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Categoria</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Prezzo</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Stock</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Stato</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Azioni</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($products ?? \App\Models\Product::query()->take(0)->get() as $product)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800">
                                            <x-icons.package class="h-5 w-5 text-slate-400" />
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900 dark:text-white">{{ $product->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $product->sku ?? 'Nessuno SKU' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                    {{ $product->category?->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-slate-900 dark:text-white">
                                    ${{ number_format($product->price, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="{{ ($product->stock ?? 0) > 10 ? 'text-green-600 dark:text-green-400' : ($product->stock ?? 0) > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-red-600 dark:text-red-400' }} text-sm font-semibold">
                                        {{ $product->stock ?? 0 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ ($product->status ?? '') === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-400' : 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300' }}">
                                        {{ ucfirst($product->status ?? 'active') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                            class="rounded-lg p-2 text-slate-400 transition hover:text-blue-600 dark:hover:text-blue-400">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                            class="rounded-lg p-2 text-slate-400 transition hover:text-amber-600 dark:hover:text-amber-400">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Eliminare questo prodotto?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-lg p-2 text-slate-400 transition hover:text-red-600 dark:hover:text-red-400">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <x-icons.package class="mx-auto h-12 w-12 text-slate-300 dark:text-slate-700" />
                                    <p class="mt-3 text-slate-500">Nessun prodotto trovato</p>
                                    <a href="{{ route('admin.products.create') }}" class="mt-3 inline-block text-sm font-semibold text-blue-600 hover:text-blue-500">
                                        Crea il primo prodotto →
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
