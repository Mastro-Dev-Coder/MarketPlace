<x-layout>
    <x-slot:title>Codici Sconto - Admin - MarketOS</x-slot:title>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
        <header class="bg-white border-b border-slate-200 dark:bg-slate-950 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Codici Sconto</h1>
                        <p class="text-slate-600 dark:text-slate-300">Crea e gestisci codici promozionali</p>
                    </div>
                    <button class="flex items-center gap-2 rounded-2xl bg-blue-600 px-5 py-2.5 font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Nuovo Codice
                    </button>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-6 py-8">
            <!-- Coupons Grid -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($coupons ?? \App\Models\Coupon::take(0)->get() as $coupon)
                    @php
                        $expired = $coupon->expires_at && now()->greaterThan($coupon->expires_at);
                        $maxUses = $coupon->usage_limit ?? null;
                        $usedCount = $coupon->used_count ?? 0;
                        $percentLeft = $maxUses ? max(0, 100 - (($usedCount / $maxUses) * 100)) : null;
                    @endphp
                    <div class="relative rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                        @if($expired)
                            <div class="absolute inset-0 z-10 flex items-center justify-center rounded-3xl bg-slate-900/50 backdrop-blur-sm">
                                <span class="rounded-full bg-slate-800 px-4 py-2 text-xs font-bold text-white uppercase tracking-wider">Scaduto</span>
                            </div>
                        @endif
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                                    <x-icons.tag class="h-4 w-4" />
                                    {{ $coupon->code }}
                                </div>
                                <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">
                                    @if($coupon->type === 'percent')
                                        {{ $coupon->value }}% di sconto
                                    @else
                                        ${{ number_format($coupon->value, 2) }} di sconto
                                    @endif
                                </p>
                            </div>
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                                @if(!$expired) bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-400
                                @else bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-400
                                @endif">
                                {{ $expired ? 'Scaduto' : 'Attivo' }}
                            </span>
                        </div>

                        @if($maxUses)
                            <div class="mt-4">
                                <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                    <span>Utilizzi: {{ $usedCount }}/{{ $maxUses }}</span>
                                    <span>{{ round(100 - ($usedCount / $maxUses * 100)) }}% rimasto</span>
                                </div>
                                <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                    <div class="h-full rounded-full {{ $percentLeft < 25 ? 'bg-red-500' : ($percentLeft < 60 ? 'bg-amber-500' : 'bg-green-500') }}"
                                        style="width: {{ $percentLeft }}%"></div>
                                </div>
                            </div>
                        @endif

                        @if($coupon->starts_at || $coupon->expires_at)
                            <div class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                                @if($coupon->starts_at)
                                    <p>Inizio: {{ \Carbon\Carbon::parse($coupon->starts_at)->format('d M Y') }}</p>
                                @endif
                                @if($coupon->expires_at)
                                    <p>Scadenza: {{ \Carbon\Carbon::parse($coupon->expires_at)->format('d M Y') }}</p>
                                @endif
                            </div>
                        @endif

                        <div class="mt-4 flex gap-2 border-t border-slate-200 pt-4 dark:border-slate-700">
                            <button class="flex-1 rounded-xl border border-slate-200 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                Modifica
                            </button>
                            <button class="rounded-xl p-2 text-slate-400 hover:text-red-600 dark:hover:text-red-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                @empty
                    @foreach([
                        ['code' => 'SUMMER25', 'type' => 'percent', 'value' => 25, 'used' => 34, 'limit' => 100],
                        ['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'used' => 120, 'limit' => 500],
                        ['code' => 'FREESHIP', 'type' => 'fixed', 'value' => 12, 'used' => 56, 'limit' => null],
                    ] as $c)
                        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-600 dark:bg-blue-950/50 dark:text-blue-400">
                                        <x-icons.tag class="h-4 w-4" />
                                        {{ $c['code'] }}
                                    </div>
                                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">
                                        @if($c['type'] === 'percent') {{ $c['value'] }}% di sconto @else ${{ $c['value'] }} di sconto @endif
                                    </p>
                                </div>
                                <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800 dark:bg-green-900/50 dark:text-green-400">
                                    Attivo
                                </span>
                            </div>
                            @if($c['limit'])
                                <div class="mt-4">
                                    <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                        <span>Utilizzi: {{ $c['used'] }}/{{ $c['limit'] }}</span>
                                        <span>{{ round(100 - ($c['used'] / $c['limit'] * 100)) }}% rimasto</span>
                                    </div>
                                    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                        <div class="h-full rounded-full bg-green-500" style="width: {{ max(0, 100 - ($c['used'] / $c['limit'] * 100)) }}%"></div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
