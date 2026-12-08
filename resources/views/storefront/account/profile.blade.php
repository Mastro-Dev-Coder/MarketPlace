<x-layout>
    <x-slot:title>Il Mio Profilo - MarketOS</x-slot:title>

    <div class="bg-white py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-3xl px-6">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Il Mio Profilo</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-300">Aggiorna le tue informazioni personali</p>

            <div class="mt-10 space-y-6">
                <!-- Avatar Section -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Foto Profilo</h2>
                    <div class="mt-4 flex items-center gap-6">
                        <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-blue-600 text-2xl font-bold text-white">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <button type="button" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                Carica Foto
                            </button>
                            <p class="mt-2 text-xs text-slate-500">JPG, PNG o GIF. Max 2 MB.</p>
                        </div>
                    </div>
                </div>

                <!-- Personal Info -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Informazioni Personali</h2>
                    <form method="POST" action="{{ route('account.profile.update') }}" class="mt-4 space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Nome *</label>
                                <input type="text" name="name" value="{{ old('name', Auth::user()->name ?? '') }}" required
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Email *</label>
                                <input type="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" required
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Telefono</label>
                            <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone ?? '') }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div class="flex justify-end gap-3 pt-4">
                            <button type="button" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300">
                                Annulla
                            </button>
                            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 font-semibold text-white transition hover:bg-blue-700">
                                Salva Modifiche
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Cambia Password</h2>
                    <form method="POST" action="{{ route('account.password.update') }}" class="mt-4 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Password Attuale</label>
                            <div class="relative mt-1.5">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                    <x-icons.lock class="h-5 w-5 text-slate-400" />
                                </div>
                                <input type="password" name="current_password" required
                                    class="block w-full rounded-xl border border-slate-200 bg-slate-50 pl-12 pr-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Nuova Password</label>
                            <input type="password" name="password" required minlength="8"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Conferma Nuova Password</label>
                            <input type="password" name="password_confirmation" required minlength="8"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-2.5 font-semibold text-white transition hover:bg-blue-700">
                                Aggiorna Password
                            </button>
                        </div>
                    </form>
                </div>

                @if($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 dark:border-red-800/50 dark:bg-red-950/50">
                        <div class="flex items-start gap-3">
                            <x-icons.alert-circle class="h-5 w-5 text-red-500" />
                            <p class="text-sm font-medium text-red-700 dark:text-red-400">{{ $errors->first() }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>
