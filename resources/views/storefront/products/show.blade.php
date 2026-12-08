<x-layout>
    <x-slot:title>{{ $product->name ?? 'Prodotto' }} - MarketOS</x-slot:title>

    <div class="bg-white py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6">
            <!-- Breadcrumb -->
            <nav class="mb-8 flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Home</a>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <a href="{{ route('shop.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Shop</a>
                @if($product->category ?? null)
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-blue-600 dark:hover:text-blue-400">{{ $product->category->name }}</a>
                @endif
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-slate-700 dark:text-slate-200">{{ $product->name ?? 'Prodotto' }}</span>
            </nav>

            <div class="grid gap-10 lg:grid-cols-2">
                <!-- Product Image -->
                <div class="space-y-4">
                    <div class="relative overflow-hidden rounded-3xl bg-slate-100 dark:bg-slate-800">
                        <div class="aspect-square flex items-center justify-center">
                            <x-icons.package class="h-24 w-24 text-slate-300 dark:text-slate-700" />
                        </div>
                        @if($product->on_sale ?? false)
                            <span class="absolute left-6 top-6 rounded-full bg-red-500 px-4 py-1.5 text-xs font-bold text-white">
                                -{{ $product->discount_percent ?? 20 }}%
                            </span>
                        @endif
                        <button class="absolute right-6 top-6 rounded-full bg-white p-3 text-slate-600 shadow-lg transition hover:text-pink-500 dark:bg-slate-900 dark:text-slate-300">
                            <x-icons.heart class="h-5 w-5" />
                        </button>
                    </div>
                    <div class="grid grid-cols-4 gap-3">
                        @for($i = 1; $i <= 4; $i++)
                            <div class="cursor-pointer overflow-hidden rounded-2xl border-2 border-transparent bg-slate-100 transition hover:border-blue-500 dark:bg-slate-800">
                                <div class="aspect-square flex items-center justify-center">
                                    <x-icons.package class="h-8 w-8 text-slate-300 dark:text-slate-700" />
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Product Info -->
                <div>
                    <p class="text-sm font-medium text-blue-600 dark:text-blue-400">
                        {{ $product->category->name ?? 'Categoria' }}
                    </p>
                    <h1 class="mt-3 text-3xl font-bold text-slate-900 lg:text-4xl dark:text-white">
                        {{ $product->name ?? 'Nome Prodotto' }}
                    </h1>

                    <div class="mt-4 flex items-center gap-4">
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <x-icons.star class="h-5 w-5 {{ $i <= ($product->rating ?? 4) ? 'text-yellow-400 fill-yellow-400' : 'text-slate-300 dark:text-slate-700' }}" />
                            @endfor
                        </div>
                        <span class="text-sm text-slate-500">
                            {{ $product->reviews_count ?? 0 }} recensioni
                        </span>
                        <span class="text-sm text-slate-500">|</span>
                        <span class="text-sm text-slate-500">
                            @if(($product->stock ?? 0) > 0)
                                <span class="text-green-600 dark:text-green-400">Disponibile</span>
                            @else
                                <span class="text-red-600 dark:text-red-400">ESAURITO</span>
                            @endif
                        </span>
                    </div>

                    <div class="mt-6 flex items-baseline gap-3">
                        <span class="text-4xl font-bold text-slate-900 dark:text-white">
                            ${{ number_format($product->price ?? 0, 2) }}
                        </span>
                        @if(isset($product->compare_at_price))
                            <span class="text-xl text-slate-400 line-through">
                                ${{ number_format($product->compare_at_price, 2) }}
                            </span>
                        @endif
                    </div>

                    @if($product->short_description ?? false)
                        <p class="mt-6 text-slate-600 dark:text-slate-300">
                            {{ $product->short_description }}
                        </p>
                    @endif

                    <div class="mt-8 space-y-6">
                        <!-- Quantity -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Quantità</label>
                            <div class="mt-2 flex items-center gap-3">
                                <div class="flex items-center rounded-2xl border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-800">
                                    <button type="button" class="px-4 py-3 text-slate-600 transition hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-700">−</button>
                                    <span id="qty" class="px-4 py-3 font-semibold text-slate-900 dark:text-white">1</span>
                                    <button type="button" class="px-4 py-3 text-slate-600 transition hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-700">+</button>
                                </div>
                                <span class="text-sm text-slate-500">
                                    {{ $product->stock ?? 0 }} pezzi disponibili
                                </span>
                            </div>
                        </div>

                        <!-- Add to Cart -->
                        <div class="flex gap-3">
                            <button type="button" class="flex-1 inline-flex items-center justify-center gap-2 rounded-2xl bg-blue-600 px-8 py-4 font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-700">
                                <x-icons.shopping-bag class="h-5 w-5" />
                                Aggiungi al Carrello
                            </button>
                            <button type="button" class="inline-flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-200 text-slate-600 transition hover:border-pink-500 hover:text-pink-500 dark:border-slate-700 dark:text-slate-300">
                                <x-icons.heart class="h-6 w-6" />
                            </button>
                        </div>

                        <button type="button" class="w-full flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-8 py-4 font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                            <x-icons.dollar-sign class="h-5 w-5" />
                            Acquista Ora
                        </button>
                    </div>

                    <!-- Trust Meta -->
                    <div class="mt-8 flex flex-wrap gap-6 border-t border-slate-200 pt-6 dark:border-slate-800">
                        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <x-icons.truck class="h-5 w-5 text-blue-600" />
                            Spedizione gratuita oltre €99
                        </div>
                        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <x-icons.refresh class="h-5 w-5 text-blue-600" />
                            Reso entro 30 giorni
                        </div>
                        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <x-icons.shield class="h-5 w-5 text-blue-600" />
                            Garanzia ufficiale
                        </div>
                    </div>

                    <!-- Full Description -->
                    @if($product->description ?? false)
                        <div class="mt-8 border-t border-slate-200 pt-8 dark:border-slate-800">
                            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Descrizione</h2>
                            <div class="mt-4 space-y-3 text-slate-600 dark:text-slate-300">
                                {{ $product->description }}
                            </div>
                        </div>
                    @endif

                    <!-- Product Meta -->
                    <div class="mt-8 grid grid-cols-2 gap-4 rounded-3xl border border-slate-200 bg-slate-50 p-6 dark:border-slate-800 dark:bg-slate-900">
                        @if($product->sku ?? false)
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">SKU</p>
                                <p class="mt-1 text-sm font-mono text-slate-900 dark:text-white">{{ $product->sku }}</p>
                            </div>
                        @endif
                        @if($product->brand ?? false)
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Marca</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">{{ $product->brand->name }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Categoria</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">{{ $product->category->name ?? 'N/D' }}</p>
                        </div>
                        @if(($product->stock ?? -1) >= 0)
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Disponibilità</p>
                                <p class="mt-1 text-sm font-semibold {{ ($product->stock ?? 0) > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ ($product->stock ?? 0) > 0 ? 'In magazzino' : 'Esaurito' }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
