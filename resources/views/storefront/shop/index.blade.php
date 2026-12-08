<x-layout>
    <x-slot:title>Shop - MarketOS</x-slot:title>

    <!-- Page Header -->
    <section class="bg-white pt-12 pb-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Tutti i Prodotti</h1>
                    <p class="mt-2 text-slate-600 dark:text-slate-300">Scopri la nostra collezione completa</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-500">{{ $products->total() ?? 0 }} prodotti</span>
                    <div class="relative">
                        <select class="appearance-none rounded-xl border border-slate-200 bg-white px-4 py-2.5 pr-10 text-sm font-medium text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                            <option>Ordina per: Prezzo crescente</option>
                            <option>Prezzo decrescente</option>
                            <option>Più venduti</option>
                            <option>Nuovi arrivi</option>
                        </select>
                        <x-icons.chevron-down class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop Grid -->
    <section class="bg-slate-50 py-8 dark:bg-slate-900">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-8 lg:grid-cols-4">
                <!-- Sidebar Filters -->
                <aside class="lg:col-span-1">
                    <div class="sticky top-28 space-y-6">
                        <form method="GET" action="{{ route('shop.index') }}">
                            <!-- Search -->
                            <div class="rounded-3xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                                <h3 class="font-semibold text-slate-900 dark:text-white">Cerca</h3>
                                <div class="mt-4 relative">
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cerca prodotti..." 
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:focus:bg-slate-950">
                                    <x-icons.search class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="rounded-3xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                                <h3 class="font-semibold text-slate-900 dark:text-white">Categorie</h3>
                                <div class="mt-4 space-y-3">
                                    @forelse($categories ?? [] as $category)
                                        <label class="flex cursor-pointer items-center gap-3">
                                            <input type="checkbox" name="category[]" value="{{ $category->slug }}" 
                                                {{ in_array($category->slug, request('category', [])) ? 'checked' : '' }}
                                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                            <span class="text-sm text-slate-700 dark:text-slate-300">{{ $category->name }}</span>
                                            <span class="ml-auto text-xs text-slate-500">({{ $category->products_count ?? 0 }})</span>
                                        </label>
                                    @empty
                                        @foreach(['Elettronica', 'Abbigliamento', 'Casa', 'Sport'] as $cat)
                                            <label class="flex cursor-pointer items-center gap-3">
                                                <input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                                <span class="text-sm text-slate-700 dark:text-slate-300">{{ $cat }}</span>
                                            </label>
                                        @endforeach
                                    @endforelse
                                </div>
                            </div>

                            <!-- Price Range -->
                            <div class="rounded-3xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                                <h3 class="font-semibold text-slate-900 dark:text-white">Fascia di prezzo</h3>
                                <div class="mt-4 space-y-3">
                                    <div class="flex items-center gap-2">
                                        <input type="number" placeholder="Min" name="price_min" value="{{ request('price_min') }}"
                                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                        <span class="text-slate-400">€</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" placeholder="Max" name="price_max" value="{{ request('price_max') }}"
                                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                        <span class="text-slate-400">€</span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="w-full rounded-2xl bg-blue-600 py-3 font-semibold text-white transition hover:bg-blue-700">
                                Applica filtri
                            </button>
                        </form>
                    </div>
                </aside>

                <!-- Products Grid -->
                <div class="lg:col-span-3">
                    @if($products->count() > 0)
                        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($products as $product)
                                <article class="group rounded-3xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                                    <div class="relative aspect-square overflow-hidden rounded-t-3xl bg-slate-100 dark:bg-slate-800">
                                        @if($product->on_sale ?? false)
                                            <span class="absolute left-4 top-4 rounded-full bg-red-500 px-3 py-1 text-xs font-bold text-white">-{{ $product->discount_percent ?? 20 }}%</span>
                                        @endif
                                        <div class="absolute inset-0 flex items-center justify-center text-slate-300">
                                            <x-icons.package class="h-12 w-12" />
                                        </div>
                                        <button class="absolute right-4 top-4 rounded-full bg-white p-2.5 text-slate-600 shadow-lg transition hover:text-pink-500 dark:bg-slate-900 dark:text-slate-300">
                                            <x-icons.heart class="h-5 w-5" />
                                        </button>
                                    </div>
                                    <div class="p-5">
                                        <p class="text-xs font-medium text-slate-500">{{ $product->category->name ?? 'Categoria' }}</p>
                                        <h3 class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $product->name }}</h3>
                                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ \Illuminate\Support\Str::limit($product->short_description ?? 'Descrizione prodotto', 60) }}</p>
                                        <div class="mt-4 flex items-end justify-between">
                                            <div>
                                                <span class="text-xl font-bold text-slate-900 dark:text-white">${{ number_format($product->price, 2) }}</span>
                                                @if(isset($product->original_price))
                                                    <span class="ml-2 text-sm text-slate-400 line-through">${{ number_format($product->original_price, 2) }}</span>
                                                @endif
                                            </div>
                                            <button class="rounded-xl bg-blue-600 p-2.5 text-white transition hover:bg-blue-700">
                                                <x-icons.cart class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <div class="mt-3 flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <x-icons.star class="h-4 w-4 {{ $i <= ($product->rating ?? 4) ? 'text-yellow-400' : 'text-slate-300' }}" />
                                            @endfor
                                            <span class="ml-1 text-xs text-slate-500">({{ $product->reviews_count ?? 0 }})</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($products->hasPages())
                            <div class="mt-12">
                                {{ $products->links() }}
                            </div>
                        @endif
                    @else
                        <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center dark:border-slate-700 dark:bg-slate-900">
                            <x-icons.package class="mx-auto h-16 w-16 text-slate-300" />
                            <h3 class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">Nessun prodotto trovato</h3>
                            <p class="mt-2 text-slate-500">Prova a modificare i filtri di ricerca</p>
                            <a href="{{ route('shop.index') }}" class="mt-6 inline-block rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">
                                Resetta filtri
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layout>