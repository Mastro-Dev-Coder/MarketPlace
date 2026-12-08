<x-layout>
    <x-slot:title>Password Dimenticata - MarketOS</x-slot:title>

    <div class="min-h-[calc(100vh-12rem)] bg-gradient-to-b from-slate-50 to-white dark:from-slate-900 dark:to-slate-950">
        <div class="mx-auto max-w-md px-6 py-16">
            <div class="text-center">
                <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-600/10 dark:bg-blue-500/10">
                    <x-icons.mail class="h-8 w-8 text-blue-600 dark:text-blue-400" />
                </div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Password dimenticata?</h1>
                <p class="mt-2 text-slate-600 dark:text-slate-300">Ti invieremo un link per reimpostare la tua password</p>
            </div>

            @if (session('status'))
                <div class="mt-8 rounded-2xl border border-green-200 bg-green-50 p-4 dark:border-green-800/50 dark:bg-green-950/50">
                    <div class="flex items-start gap-3">
                        <x-icons.check-circle class="h-5 w-5 text-green-500" />
                        <p class="text-sm font-medium text-green-700 dark:text-green-400">{{ session('status') }}</p>
                    </div>
                </div>
            @endif

            <div class="mt-10 rounded-3xl border border-slate-200 bg-white p-8 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 dark:border-red-800/50 dark:bg-red-950/50">
                        <div class="flex items-start gap-3">
                            <x-icons.alert-circle class="h-5 w-5 text-red-500" />
                            <p class="text-sm font-medium text-red-700 dark:text-red-400">{{ $errors->first() }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Email</label>
                        <div class="relative mt-1.5">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <x-icons.mail class="h-5 w-5 text-slate-400" />
                            </div>
                            <input id="email" name="email" type="email" required autofocus
                                class="block w-full rounded-2xl border border-slate-200 bg-slate-50 pl-12 pr-4 py-3 text-slate-900 shadow-sm transition focus:border-blue-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                placeholder="tuo@email.com" value="{{ old('email') }}">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full rounded-2xl bg-blue-600 py-3.5 font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-700">
                        Invia Link di Reset
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-600 dark:text-slate-300">
                    Ti ricordi la password?
                    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-500 dark:text-blue-400">
                        Accedi
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
