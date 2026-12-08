<x-layout>
    <x-slot:title>I Miei Indirizzi - MarketOS</x-slot:title>

    <div class="bg-white py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-5xl px-6">

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 dark:text-white">I Miei Indirizzi</h1>
                    <p class="mt-2 text-slate-600 dark:text-slate-300">Gestisci i tuoi indirizzi di spedizione e fatturazione</p>
                </div>
                <button id="add-address-btn" type="button"
                    class="flex items-center gap-2 rounded-2xl bg-blue-600 px-5 py-2.5 font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Nuovo Indirizzo
                </button>
            </div>

            {{-- Add Address Form (hidden by default, shown with JS) --}}
            <div id="add-address-form" class="mt-8 hidden">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Aggiungi Indirizzo</h2>
                    <form method="POST" action="{{ route('account.addresses.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Tipo *</label>
                            <select name="type" required
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                <option value="shipping">Spedizione</option>
                                <option value="billing">Fatturazione</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Indirizzo *</label>
                            <input type="text" name="line_1" required
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Indirizzo 2</label>
                            <input type="text" name="line_2"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Città *</label>
                            <input type="text" name="city" required
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">CAP *</label>
                            <input type="text" name="postal_code" required
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Nazione *</label>
                            <input type="text" name="country" value="Italia" required
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div class="sm:col-span-2 flex items-center gap-3">
                            <input type="checkbox" name="is_default" id="is_default"
                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <label for="is_default" class="text-sm text-slate-700 dark:text-slate-200">Imposta come indirizzo predefinito</label>
                        </div>
                        <div class="sm:col-span-2 flex gap-3">
                            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 font-semibold text-white transition hover:bg-blue-700">
                                Salva Indirizzo
                            </button>
                            <button type="button" id="cancel-address" class="rounded-xl border border-slate-200 px-6 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300">
                                Annulla
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Address Cards --}}
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @php $addresses = Auth::user()?->addresses ?? collect(); @endphp
                @if($addresses->count() > 0)
                    @foreach($addresses as $address)
                        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-2">
                                    @if($address->type === 'billing')
                                        <x-icons.dollar-sign class="h-5 w-5 text-blue-600" />
                                    @else
                                        <x-icons.truck class="h-5 w-5 text-blue-600" />
                                    @endif
                                    <h3 class="font-semibold text-slate-900 dark:text-white">
                                        {{ ucfirst($address->type ?? 'indirizzo') }}
                                    </h3>
                                </div>
                                @if($address->is_default)
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                        Predefinito
                                    </span>
                                @endif
                            </div>
                            <div class="mt-4 space-y-1 text-sm text-slate-600 dark:text-slate-300">
                                <p>{{ $address->line_1 }}</p>
                                @if($address->line_2)
                                    <p>{{ $address->line_2 }}</p>
                                @endif
                                <p>{{ $address->city ?? '' }}, {{ $address->postal_code ?? '' }}</p>
                                <p>{{ $address->country ?? '' }}</p>
                            </div>
                            <div class="mt-4 flex gap-2 border-t border-slate-200 pt-4 dark:border-slate-800">
                                <button class="text-sm font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400">Modifica</button>
                                <button class="text-sm font-medium text-red-600 hover:text-red-500">Elimina</button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="sm:col-span-2 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-12 text-center dark:border-slate-700 dark:bg-slate-900">
                        <x-icons.arrow-right class="mx-auto h-12 w-12 text-slate-300" />
                        <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">Nessun indirizzo salvato</h3>
                        <p class="mt-2 text-slate-500">Aggiungi il tuo primo indirizzo per velocizzare il checkout</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.getElementById('add-address-btn')?.addEventListener('click', () => {
            document.getElementById('add-address-form')?.classList.remove('hidden');
        });
        document.getElementById('cancel-address')?.addEventListener('click', () => {
            document.getElementById('add-address-form')?.classList.add('hidden');
        });
    </script>
</x-layout>
