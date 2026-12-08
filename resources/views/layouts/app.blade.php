<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{dark: localStorage.theme === 'dark'}" x-init="$watch('dark', v => localStorage.theme = v ? 'dark' : 'light'); if(dark) document.documentElement.classList.add('dark')" :class="{dark}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 transition-colors duration-300 dark:bg-slate-950 dark:text-slate-100">
    <div class="min-h-screen">
        <header class="sticky top-0 z-50 border-b border-white/40 bg-white/70 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/70">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight">MarketOS</a>
                <nav class="flex items-center gap-6 text-sm">
                    <a href="{{ route('shop.index') }}" class="hover:text-blue-600">Shop</a>
                    <button class="rounded-xl border px-3 py-1" @click="dark = !dark">Theme</button>
                    <a href="{{ route('admin.dashboard') }}" class="rounded-xl bg-slate-900 px-3 py-1 text-white dark:bg-white dark:text-slate-900">Admin</a>
                </nav>
            </div>
        </header>
        <main>{{ $slot }}</main>
    </div>
</body>
</html>
