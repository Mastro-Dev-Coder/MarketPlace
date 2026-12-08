<x-layout>
    <x-slot:title>Admin Dashboard - MarketOS</x-slot:title>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200 dark:bg-slate-950 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Dashboard Amministrativa</h1>
                        <p class="text-slate-600 dark:text-slate-300">Benvenuto! Ecco le statistiche generali del tuo store</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <x-icons.download class="mr-2 inline h-4 w-4" />
                            Esporta dati
                        </button>
                        <a href="{{ route('home') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            <x-icons.external-link class="mr-2 inline h-4 w-4" />
                            Vai al sito
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-6 py-8">
            <!-- Stats Overview -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Ricavi totali</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">${{ number_format($stats['revenue'] ?? 0, 2) }}</p>
                            <p class="mt-1 text-xs text-green-600">+12% rispetto al mese scorso</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                            <x-icons.dollar-sign class="h-7 w-7" />
                        </div>
                    </div>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Ordini</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ $stats['orders'] ?? 0 }}</p>
                            <p class="mt-1 text-xs text-green-600">+8% rispetto al mese scorso</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400">
                            <x-icons.shopping-bag class="h-7 w-7" />
                        </div>
                    </div>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Prodotti</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ $stats['products'] ?? 0 }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $stats['low_stock'] ?? 0 }} in scarsa disponibilità</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400">
                            <x-icons.package class="h-7 w-7" />
                        </div>
                    </div>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Utenti</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ $stats['users'] ?? 0 }}</p>
                            <p class="mt-1 text-xs text-green-600">+15% rispetto al mese scorso</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-purple-100 text-purple-600 dark:bg-purple-950/50 dark:text-purple-400">
                            <x-icons.users class="h-7 w-7" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Azioni rapide</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <a href="#" class="group rounded-2xl border border-slate-200 bg-white p-5 text-center transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white dark:bg-blue-950/50 dark:text-blue-400">
                            <x-icons.plus class="h-6 w-6" />
                        </div>
                        <p class="mt-3 font-medium text-slate-900 dark:text-white">Aggiungi prodotto</p>
                    </a>
                    <a href="#" class="group rounded-2xl border border-slate-200 bg-white p-5 text-center transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white dark:bg-emerald-950/50 dark:text-emerald-400">
                            <x-icons.shopping-cart class="h-6 w-6" />
                        </div>
                        <p class="mt-3 font-medium text-slate-900 dark:text-white">Nuovi ordini</p>
                    </a>
                    <a href="#" class="group rounded-2xl border border-slate-200 bg-white p-5 text-center transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600 transition group-hover:bg-amber-600 group-hover:text-white dark:bg-amber-950/50 dark:text-amber-400">
                            <x-icons.users class="h-6 w-6" />
                        </div>
                        <p class="mt-3 font-medium text-slate-900 dark:text-white">Gestisci utenti</p>
                    </a>
                    <a href="#" class="group rounded-2xl border border-slate-200 bg-white p-5 text-center transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-purple-600 transition group-hover:bg-purple-600 group-hover:text-white dark:bg-purple-950/50 dark:text-purple-400">
                            <x-icons.settings class="h-6 w-6" />
                        </div>
                        <p class="mt-3 font-medium text-slate-900 dark:text-white">Impostazioni</p>
                    </a>
                </div>
            </div>

            <!-- Recent Orders Table -->
            <div class="mt-8">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Ordini recenti</h2>
                    <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-700">Vedi tutti</a>
                </div>
                <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                    <table class="w-full">
                        <thead class="bg-slate-50 dark:bg-slate-800/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Cliente</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Totale</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Stato</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @forelse($recentOrders ?? [] as $order)
                                <tr>
                                    <td class="px-6 py-4 font-mono text-sm text-slate-900 dark:text-white">#{{ $order->id }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">{{ $order->user->name ?? 'Guest' }}</td>
                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">${{ number_format($order->total, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-500">{{ $order->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Nessun ordine recente</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layout>