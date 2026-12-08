<x-layout>
    <x-slot:title>Il Mio Account - MarketOS</x-slot:title>

    <div class="bg-white py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-600 text-xl font-bold text-white">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                            {{ Auth::user()->name ?? 'Ospite' }}
                        </h1>
                        <p class="text-sm text-slate-500">{{ Auth::user()->email ?? '' }}</p>
                    </div>
                </div>
                <a href="{{ route('logout') }}" method="POST"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST">
                        @csrf
                    </form>
                    <span>Esci</span>
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-[260px_1fr]">
                <!-- Sidebar -->
                <nav class="space-y-2 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <a href="{{ route('account.dashboard') }}" class="flex items-center gap-3 rounded-xl bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('account.orders') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                        I Miei Ordini
                    </a>
                    <a href="{{ route('account.addresses') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        Indirizzi
                    </a>
                    <a href="{{ route('account.profile') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        Profilo
                    </a>
                </nav>

                <!-- Dashboard Content -->
                <div class="space-y-6">
                    <!-- Welcome Banner -->
                    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-600 to-indigo-600 p-8 text-white">
                        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
                        <div class="relative">
                            <h2 class="text-2xl font-bold">Bentornato, {{ explode(' ', Auth::user()->name ?? '')[0] }}! 👋</h2>
                            <p class="mt-2 text-blue-100">Gestisci i tuoi ordini e profilo da qui</p>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                            <x-icons.shopping-bag class="h-6 w-6 text-blue-600" />
                            <p class="mt-3 text-2xl font-bold text-slate-900 dark:text-white">
                                {{ Auth::user()?->orders?->count() ?? 0 }}
                            </p>
                            <p class="text-sm text-slate-500">Ordini totali</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                            <x-icons.package class="h-6 w-6 text-emerald-600" />
                            <p class="mt-3 text-2xl font-bold text-slate-900 dark:text-white">
                                {{ Auth::user()?->orders?->where('status', 'completed')->count() ?? 0 }}
                            </p>
                            <p class="text-sm text-slate-500">Completati</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                            <x-icons.heart class="h-6 w-6 text-pink-600" />
                            <p class="mt-3 text-2xl font-bold text-slate-900 dark:text-white">0</p>
                            <p class="text-sm text-slate-500">Preferiti</p>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4 dark:border-slate-800">
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Ordini Recenti</h2>
                            <a href="{{ route('account.orders') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-500 dark:text-blue-400">
                                Vedi tutti
                            </a>
                        </div>
                        @php $orders = Auth::user()?->orders ?? collect(); @endphp
                        @if($orders->count() > 0)
                            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                                @foreach($orders->take(3) as $order)
                                    <div class="flex items-center justify-between px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                                                <x-icons.package class="h-5 w-5" />
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-900 dark:text-white">
                                                    #{{ $order->number ?? $order->id }}
                                                </p>
                                                <p class="text-xs text-slate-500">
                                                    {{ $order->created_at?->format('d M Y') ?? '' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <span class="font-bold text-slate-900 dark:text-white">
                                                ${{ number_format($order->grand_total ?? 0, 2) }}
                                            </span>
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium
                                                @if(($order->status ?? '') === 'completed') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-400
                                                @elseif(($order->status ?? '') === 'pending') bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-400
                                                @else bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300
                                                @endif
                                            ">
                                                {{ ucfirst($order->status ?? 'pending') }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="px-6 py-10 text-center">
                                <x-icons.package class="mx-auto h-12 w-12 text-slate-300" />
                                <p class="mt-3 text-slate-500">Nessun ordine ancora</p>
                                <a href="{{ route('shop.index') }}" class="mt-3 inline-block text-sm font-semibold text-blue-600 hover:text-blue-500 dark:text-blue-400">
                                    Inizia a fare shopping →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
