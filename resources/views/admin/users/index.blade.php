<x-layout>
    <x-slot:title>Utenti - Admin - MarketOS</x-slot:title>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
        <header class="bg-white border-b border-slate-200 dark:bg-slate-950 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Utenti</h1>
                        <p class="text-slate-600 dark:text-slate-300">Gestisci gli account degli utenti</p>
                    </div>
                    <a href="{{ route('admin.users.create') }}"
                        class="flex items-center gap-2 rounded-2xl bg-blue-600 px-5 py-2.5 font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Nuovo Utente
                    </a>
                </div>
            </div>
        </header>

        <div class="max-w-7xl mx-auto px-6 py-8">
            <!-- User Cards -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($users ?? \App\Models\User::take(0)->get() as $user)
                    <div class="flex items-center gap-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-lg font-bold text-white">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="font-semibold text-slate-900 dark:text-white truncate">{{ $user->name }}</p>
                                @if($user->is_admin)
                                    <span class="inline-flex rounded-full bg-purple-100 px-2 py-0.5 text-[10px] font-bold text-purple-700 dark:bg-purple-900/50 dark:text-purple-300">
                                        Admin
                                    </span>
                                @endif
                                @if($user->is_suspended)
                                    <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-bold text-red-700 dark:bg-red-900/50 dark:text-red-300">
                                        Sospeso
                                    </span>
                                @endif
                            </div>
                            <p class="mt-0.5 truncate text-sm text-slate-500">{{ $user->email }}</p>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $user->orders?->count() ?? 0 }} ordini
                            </p>
                        </div>
                        <div class="flex flex-col gap-1 shrink-0">
                            <a href="{{ route('admin.users.show', $user) }}" class="rounded-lg p-2 text-slate-400 hover:text-blue-600 dark:hover:text-blue-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            </a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg p-2 text-slate-400 hover:text-amber-600 dark:hover:text-amber-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    @foreach([
                        ['name' => 'Mario Rossi', 'email' => 'mario@example.com', 'orders' => 12],
                        ['name' => 'Giulia Bianchi', 'email' => 'giulia@example.com', 'orders' => 8],
                        ['name' => 'Luca Verdi', 'email' => 'luca@example.com', 'orders' => 5],
                    ] as $u)
                        <div class="flex items-center gap-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-lg font-bold text-white">
                                {{ substr($u['name'], 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-slate-900 dark:text-white truncate">{{ $u['name'] }}</p>
                                    <span class="inline-flex rounded-full bg-purple-100 px-2 py-0.5 text-[10px] font-bold text-purple-700 dark:bg-purple-900/50 dark:text-purple-300">Admin</span>
                                </div>
                                <p class="mt-0.5 truncate text-sm text-slate-500">{{ $u['email'] }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $u['orders'] }} ordini</p>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
