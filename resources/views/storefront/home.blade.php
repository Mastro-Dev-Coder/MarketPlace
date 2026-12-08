<x-layout>
    <x-slot:title>MarketOS - Premium E-Commerce Store</x-slot:title>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-white dark:bg-slate-950">
        <div class="absolute inset-0 -z-10">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(59,130,246,0.15),transparent_40%)] dark:bg-[radial-gradient(ellipse_at_top,_rgba(59,130,246,0.25),transparent_40%)]"></div>
        </div>
        <div class="mx-auto max-w-7xl px-6 py-20 lg:py-28">
            <div class="grid gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="flex flex-col justify-center">
                    <div class="inline-flex w-fit items-center rounded-full bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                        <x-icons.sparkles class="mr-1.5 h-3.5 w-3.5" />
                        Premium Collection 2025
                    </div>
                    <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                        <span class="block">Scopri l'Eccellenza</span>
                        <span class="block text-blue-600">in Ogni Dettaglio</span>
                    </h1>
                    <p class="mt-6 max-w-lg text-lg text-slate-600 dark:text-slate-300">
                        Selezioni premium per stile di vita moderno. Spedizione gratuita, reso facile in 30 giorni.
                    </p>
                    <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                        <a href="{{ route('shop.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-8 py-4 text-base font-semibold text-white shadow-xl shadow-blue-500/25 transition-all duration-200 hover:bg-blue-700 hover:shadow-blue-500/40">
                            Acquista Ora
                            <x-icons.arrow-right class="ml-2 h-5 w-5" />
                        </a>
                        <a href="#categories" class="inline-flex items-center justify-center rounded-2xl border-2 border-slate-200 bg-white px-8 py-4 text-base font-semibold text-slate-700 transition-all duration-200 hover:border-blue-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-blue-500 dark:hover:bg-slate-800">
                            Esplora Categorie
                        </a>
                    </div>
                    <div class="mt-8 flex items-center gap-6 text-sm text-slate-500 dark:text-slate-400">
                        <div class="flex items-center gap-2">
                            <x-icons.check-circle class="h-5 w-5 text-green-500" />
                            Spedizione gratuita
                        </div>
                        <div class="flex items-center gap-2">
                            <x-icons.check-circle class="h-5 w-5 text-green-500" />
                            Reso in 30 giorni
                        </div>
                        <div class="flex items-center gap-2">
                            <x-icons.check-circle class="h-5 w-5 text-green-500" />
                            Garanzia ufficiale
                        </div>
                    </div>
                </div>
                <div class="relative hidden lg:block">
                    <div class="absolute -top-12 -right-12 h-80 w-80 rounded-full bg-blue-500/20 blur-3xl"></div>
                    <div class="absolute -bottom-8 -left-8 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
                    <div class="relative rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                        <div class="aspect-[4/3] rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 p-8">
                            <div class="text-center text-white">
                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/20">
                                    <x-icons.cart class="h-8 w-8" />
                                </div>
                                <p class="text-2xl font-bold">Nuova Collezione</p>
                                <p class="mt-2 text-blue-100">Fino al 40% di sconto</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Badges -->
    <section class="border-y border-slate-200 bg-slate-50 py-8 dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div class="flex items-center justify-center gap-2 text-slate-600 dark:text-slate-300">
                    <x-icons.truck class="h-5 w-5 text-blue-600" />
                    <span class="text-sm font-medium">Spedizione 24h</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-slate-600 dark:text-slate-300">
                    <x-icons.shield class="h-5 w-5 text-blue-600" />
                    <span class="text-sm font-medium">Pagamento sicuro</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-slate-600 dark:text-slate-300">
                    <x-icons.refresh class="h-5 w-5 text-blue-600" />
                    <span class="text-sm font-medium">Reso gratuito</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-slate-600 dark:text-slate-300">
                    <x-icons.headset class="h-5 w-5 text-blue-600" />
                    <span class="text-sm font-medium">Supporto 24/7</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="bg-white py-20 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Categorie in Evidenza</h2>
                <p class="mt-3 text-slate-600 dark:text-slate-300">Scopri le nostre collezioni curate per ogni esigenza</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse($categories ?? [] as $category)
                    <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="group rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition-colors group-hover:bg-blue-600 group-hover:text-white dark:bg-blue-950/50 dark:text-blue-400 dark:group-hover:bg-blue-600">
                            <x-icons.tag class="h-8 w-8" />
                        </div>
                        <h3 class="font-semibold text-slate-900 dark:text-white">{{ $category->name }}</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $category->products_count ?? 0 }} prodotti</p>
                    </a>
                @empty
                    @foreach(['Elettronica', 'Abbigliamento', 'Casa & Giardino', 'Sport'] as $cat)
                        <a href="#" class="group rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition-colors group-hover:bg-blue-600 group-hover:text-white dark:bg-blue-950/50 dark:text-blue-400 dark:group-hover:bg-blue-600">
                                <x-icons.tag class="h-8 w-8" />
                            </div>
                            <h3 class="font-semibold text-slate-900 dark:text-white">{{ $cat }}</h3>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Scopri di più</p>
                        </a>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="bg-slate-50 py-20 dark:bg-slate-900">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-12 flex items-end justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Prodotti in Evidenza</h2>
                    <p class="mt-2 text-slate-600 dark:text-slate-300">Le selezioni più richieste del momento</p>
                </div>
                <a href="{{ route('shop.index') }}" class="hidden text-sm font-semibold text-blue-600 hover:text-blue-700 sm:inline-flex items-center dark:text-blue-400">
                    Vedi tutti
                    <x-icons.arrow-right class="ml-1 h-4 w-4" />
                </a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse($featuredProducts ?? [] as $product)
                    <article class="group rounded-3xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                        <div class="relative aspect-square overflow-hidden rounded-t-3xl bg-slate-100 dark:bg-slate-800">
                            @if($product->on_sale ?? false)
                                <span class="absolute left-4 top-4 rounded-full bg-red-500 px-3 py-1 text-xs font-bold text-white">-{{ $product->discount_percent ?? 20 }}%</span>
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center text-slate-400">
                                <x-icons.package class="h-12 w-12" />
                            </div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-medium text-slate-500">{{ $product->category->name ?? 'Categoria' }}</p>
                            <h3 class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $product->name }}</h3>
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-xl font-bold text-slate-900 dark:text-white">${{ number_format($product->price, 2) }}</span>
                                @if(isset($product->original_price))
                                    <span class="text-sm text-slate-400 line-through">${{ number_format($product->original_price, 2) }}</span>
                                @endif
                            </div>
                            <div class="mt-3 flex items-center justify-between">
                                <div class="flex items-center gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <x-icons.star class="h-4 w-4 {{ $i <= ($product->rating ?? 4) ? 'text-yellow-400' : 'text-slate-300' }}" />
                                    @endfor
                                    <span class="ml-1 text-xs text-slate-500">({{ $product->reviews_count ?? 0 }})</span>
                                </div>
                                <button class="rounded-xl bg-blue-600 p-2 text-white transition hover:bg-blue-700">
                                    <x-icons.cart class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    @for($i = 1; $i <= 4; $i++)
                        <article class="group rounded-3xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                            <div class="relative aspect-square overflow-hidden rounded-t-3xl bg-slate-100 dark:bg-slate-800">
                                <span class="absolute left-4 top-4 rounded-full bg-red-500 px-3 py-1 text-xs font-bold text-white">-20%</span>
                                <div class="absolute inset-0 flex items-center justify-center text-slate-400">
                                    <x-icons.package class="h-12 w-12" />
                                </div>
                            </div>
                            <div class="p-5">
                                <p class="text-xs font-medium text-slate-500">Elettronica</p>
                                <h3 class="mt-1 font-semibold text-slate-900 dark:text-white">Prodotto di esempio {{ $i }}</h3>
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="text-xl font-bold text-slate-900 dark:text-white">${{ 99 + $i * 10 }},00</span>
                                    <span class="text-sm text-slate-400 line-through">${{ 120 + $i * 10 }},00</span>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center gap-1">
                                        @for($j = 1; $j <= 5; $j++)
                                            <x-icons.star class="h-4 w-4 {{ $j <= 4 ? 'text-yellow-400' : 'text-slate-300' }}" />
                                        @endfor
                                        <span class="ml-1 text-xs text-slate-500">(128)</span>
                                    </div>
                                    <button class="rounded-xl bg-blue-600 p-2 text-white transition hover:bg-blue-700">
                                        <x-icons.cart class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endfor
                @endforelse
            </div>
            <div class="mt-10 text-center sm:hidden">
                <a href="{{ route('shop.index') }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400">
                    Vedi tutti i prodotti
                    <x-icons.arrow-right class="ml-1 h-4 w-4" />
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="bg-white py-20 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Cosa dicono i nostri clienti</h2>
                <p class="mt-3 text-slate-600 dark:text-slate-300">Oltre 10.000+ clienti soddisfatti</p>
            </div>
            <div class="grid gap-8 md:grid-cols-3">
                @foreach([
                    ['name' => 'Marco R.', 'text' => 'Qualità eccezionale e spedizione ultra veloce. Consigliatissimo!', 'rating' => 5],
                    ['name' => 'Giulia B.', 'text' => 'Massima precisione nelle descrizioni. Prodotto perfetto!', 'rating' => 5],
                    ['name' => 'Luca T.', 'text' => 'Customer service fantastico. Hanno risolto subito il mio problema.', 'rating' => 5]
                ] as $testimonial)
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8 dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex items-center gap-1 mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <x-icons.star class="h-5 w-5 text-yellow-400" />
                            @endfor
                        </div>
                        <p class="text-slate-700 dark:text-slate-300">"{{ $testimonial['text'] }}"</p>
                        <div class="mt-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 font-semibold text-white">
                                {{ substr($testimonial['name'], 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $testimonial['name'] }}</p>
                                <p class="text-sm text-slate-500">Cliente verificato</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="bg-blue-600 py-20 dark:bg-blue-950">
        <div class="mx-auto max-w-4xl px-6 text-center">
            <h2 class="text-3xl font-bold text-white">Iscriviti alla Newsletter</h2>
            <p class="mt-3 text-blue-100">Ricevi le ultime novità e offerte esclusive</p>
            <form class="mt-8 flex flex-col gap-4 sm:flex-row sm:justify-center">
                <input type="email" placeholder="Inserisci la tua email" class="w-full rounded-2xl border-0 bg-white/10 px-6 py-4 text-white placeholder-blue-200 backdrop-blur-sm focus:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/50 sm:w-96 dark:bg-white/10">
                <button type="submit" class="rounded-2xl bg-white px-8 py-4 font-semibold text-blue-600 transition hover:bg-blue-50">
                    Iscriviti ora
                </button>
            </form>
        </div>
    </section>
</x-layout>