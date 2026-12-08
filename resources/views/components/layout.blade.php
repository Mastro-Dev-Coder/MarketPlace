<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name') }}</title>

    <meta name="description" content="Premium modern e-commerce platform">
    <meta name="theme-color" content="#0f172a">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-slate-800 antialiased transition-colors duration-300 dark:bg-slate-950 dark:text-slate-100">

    <div class="relative min-h-screen overflow-hidden">

        <!-- Background Effects -->
        <div
            class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,rgba(59,130,246,0.12),transparent_35%)] dark:bg-[radial-gradient(circle_at_top,rgba(59,130,246,0.18),transparent_35%)]">
        </div>

        <!-- Top Promo Bar -->
        <div
            class="border-b border-slate-200 bg-slate-900 px-6 py-2 text-center text-xs font-medium tracking-wide text-white dark:border-slate-800 dark:bg-slate-100 dark:text-slate-900">
            🚀 Free shipping on orders over €99 • Premium E-Commerce Experience
        </div>

        <!-- Header -->
        <header
            class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/75 backdrop-blur-2xl transition-all duration-300 dark:border-slate-800 dark:bg-slate-950/70">

            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="group flex items-center gap-3">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 shadow-lg shadow-blue-500/20 transition-transform duration-300 group-hover:scale-105">
                        <x-icons.cart class="h-5 w-5 text-white" />
                    </div>

                    <div class="flex flex-col leading-tight">
                        <span class="text-lg font-black tracking-tight text-slate-900 dark:text-white">MarketOS</span>
                        <span class="text-xs text-slate-500 dark:text-slate-400">
                            Premium Store
                        </span>
                    </div>
                </a>

                <!-- Navigation -->
                <nav class="hidden items-center gap-8 lg:flex">

                    <a href="{{ route('home') }}"
                        class="text-sm font-medium text-slate-600 transition hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">
                        Home
                    </a>

                    <a href="{{ route('shop.index') }}"
                        class="text-sm font-medium text-slate-600 transition hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">
                        Shop
                    </a>

                    <a href="#"
                        class="text-sm font-medium text-slate-600 transition hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">
                        Categories
                    </a>

                    <a href="#"
                        class="text-sm font-medium text-slate-600 transition hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">
                        New Arrivals
                    </a>

                    <a href="#"
                        class="text-sm font-medium text-slate-600 transition hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">
                        Deals
                    </a>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-3">

                    <!-- Search -->
                    <button
                        class="hidden items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-blue-500 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-blue-500 dark:hover:text-blue-400 lg:flex">

                        <x-icons.search class="h-4 w-4" />

                        <span>Search products...</span>

                        <kbd
                            class="rounded-lg border border-slate-200 bg-slate-100 px-2 py-0.5 text-[10px] dark:border-slate-700 dark:bg-slate-800">
                            ⌘K
                        </kbd>
                    </button>

                    <!-- Wishlist -->
                    <button
                        class="relative inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 transition hover:border-pink-500 hover:text-pink-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">

                        <x-icons.heart class="h-5 w-5" />

                        <span
                            class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-pink-500 text-[10px] font-bold text-white">
                            2
                        </span>
                    </button>

                    <!-- Cart -->
                    <button
                        class="relative inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 transition hover:border-blue-500 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">

                        <x-icons.cart class="h-5 w-5" />

                        <span
                            class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-[10px] font-bold text-white">
                            3
                        </span>
                    </button>

                    <!-- Theme Toggle -->
                    <button id="theme-toggle"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 transition hover:border-yellow-400 hover:text-yellow-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300"
                        type="button" aria-label="Toggle theme">

                        <x-icons.sun class="h-5 w-5 dark:hidden" />
                        <x-icons.moon class="hidden h-5 w-5 dark:block" />
                    </button>

                    <!-- Admin -->
                    <a href="{{ route('admin.dashboard') }}"
                        class="hidden items-center gap-2 rounded-2xl bg-gradient-to-r from-slate-900 to-slate-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:scale-[1.02] hover:shadow-xl dark:from-white dark:to-slate-200 dark:text-slate-900 lg:inline-flex">

                        <x-icons.dashboard class="h-4 w-4" />

                        <span>Dashboard</span>
                    </a>

                    <!-- Mobile Menu -->
                    <button
                        class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 lg:hidden">

                        <x-icons.menu class="h-5 w-5" />
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="relative">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer
            class="mt-24 border-t border-slate-200 bg-white/80 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/80">

            <div class="mx-auto grid max-w-7xl gap-12 px-6 py-16 md:grid-cols-2 lg:grid-cols-4">

                <div>
                    <h3 class="text-lg font-bold">MarketOS</h3>
                    <p class="mt-4 text-sm leading-6 text-slate-500 dark:text-slate-400">
                        Modern premium e-commerce platform with elegant UI,
                        dark mode, smooth UX, and scalable architecture.
                    </p>
                </div>

                <div>
                    <h4 class="mb-4 text-sm font-semibold uppercase tracking-wider text-slate-900 dark:text-white">
                        Shop
                    </h4>

                    <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="#" class="hover:text-blue-600">New Arrivals</a></li>
                        <li><a href="#" class="hover:text-blue-600">Trending</a></li>
                        <li><a href="#" class="hover:text-blue-600">Categories</a></li>
                        <li><a href="#" class="hover:text-blue-600">Deals</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="mb-4 text-sm font-semibold uppercase tracking-wider text-slate-900 dark:text-white">
                        Support
                    </h4>

                    <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="#" class="hover:text-blue-600">Help Center</a></li>
                        <li><a href="#" class="hover:text-blue-600">Shipping</a></li>
                        <li><a href="#" class="hover:text-blue-600">Returns</a></li>
                        <li><a href="#" class="hover:text-blue-600">Privacy Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="mb-4 text-sm font-semibold uppercase tracking-wider text-slate-900 dark:text-white">
                        Newsletter
                    </h4>

                    <form class="space-y-3">
                        <input type="email" placeholder="Enter your email"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white dark:border-slate-700 dark:bg-slate-900">

                        <button
                            class="w-full rounded-2xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>

            <div
                class="border-t border-slate-200 px-6 py-6 text-center text-sm text-slate-500 dark:border-slate-800 dark:text-slate-400">
                © {{ date('Y') }} MarketOS. All rights reserved.
            </div>
        </footer>
    </div>
</body>

</html>
