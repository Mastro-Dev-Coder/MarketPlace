<x-layout>
    <x-slot:title>{{ $product->name ?? 'Prodotto' }} - Admin - MarketOS</x-slot:title>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
        <header class="bg-white border-b border-slate-200 dark:bg-slate-950 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        </a>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Prodotti / Dettaglio</p>
                            <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $product->name ?? '' }}</h1>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold
                            @if(($product->status ?? '') === 'active') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-400
                            @else bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300
                            @endif">
                            {{ ucfirst($product->status ?? 'active') }}
                        </span>
                        <a href="{{ route('admin.products.edit', $product) }}"
                            class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                            Modifica
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Description -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Descrizione</h2>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">
                            {{ $product->description ?? 'Nessuna descrizione disponibile.' }}
                        </p>
                    </div>

                    <!-- Images -->
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Immagini</h2>
                        @forelse(($product->images ?? collect()) as $image)
                            <div class="mt-4 h-48 w-full overflow-hidden rounded-2xl bg-slate-100 dark:bg-slate-800"></div>
                        @empty
                            <p class="mt-3 text-sm text-slate-500">Nessuna immagine caricata.</p>
                        @endforelse
                        <button class="mt-4 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300">
                            + Aggiungi Immagine
                        </button>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="space-y-6">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Informazioni</h2>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-slate-500">SKU</dt>
                                <dd class="font-mono font-semibold text-slate-900 dark:text-white">{{ $product->sku ?? 'N/A' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Categoria</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">{{ $product->category?->name ?? 'N/A' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Marca</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">{{ $product->brand?->name ?? 'N/A' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Prezzo</dt>
                                <dd class="font-bold text-slate-900 dark:text-white">${{ number_format($product->price ?? 0, 2) }}</dd>
                            </div>
                            @if($product->compare_at_price ?? false)
                                <div class="flex justify-between">
                                    <dt class="text-slate-500">Prezzo confronto</dt>
                                    <dd class="font-semibold text-slate-400 line-through">${{ number_format($product->compare_at_price, 2) }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Stock</dt>
                                <dd class="{{ ($product->stock ?? 0) > 10 ? 'text-green-600' : 'text-amber-600' }} font-semibold">{{ $product->stock ?? 0 }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">In primo piano</dt>
                                <dd class="font-semibold {{ $product->is_featured ?? false ? 'text-blue-600' : 'text-slate-400' }}">
                                    {{ ($product->is_featured ?? false) ? 'Sì' : 'No' }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-3xl border border-red-200 bg-red-50 p-6 shadow-sm dark:border-red-800/50 dark:bg-red-950/30">
                        <h2 class="text-sm font-bold text-red-700 dark:text-red-400">Zona pericolosa</h2>
                        <p class="mt-1 text-xs text-red-600 dark:text-red-300">L'eliminazione è permanente.</p>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-3" onsubmit="return confirm('Sei sicuro di voler eliminare questo prodotto?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                Elimina Prodotto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
