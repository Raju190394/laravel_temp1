<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="font-sans antialiased text-gray-900 bg-[#f8f9fa]" x-data="{ sidebarOpen: false }">
        <!-- Sidebar Backdrop (Mobile) -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-gray-900/50 z-40 lg:hidden" style="display: none;"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 w-72 bg-white border-r border-gray-100 z-50 transition-transform duration-300 ease-in-out">
            <div class="px-8 py-6 h-16 flex items-center justify-between">
                <span class="text-2xl font-black text-[#4680ff] tracking-tight">Able <span class="text-xs align-top font-bold text-gray-400">PRO v9.6.1</span></span>
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-6 mb-8 mt-4">
                <div class="bg-gray-50 rounded-2xl p-4 flex items-center gap-3 border border-gray-100">
                    <div class="w-10 h-10 rounded-full bg-[#4680ff] flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-500 font-medium tracking-wide uppercase">Administrator</p>
                    </div>
                </div>
            </div>

            <nav class="mt-4 px-3 space-y-1">
                <p class="px-6 text-[11px] font-black text-gray-400 uppercase tracking-widest mb-4">Navigation</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-3.5 rounded-xl transition-all font-semibold {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-[#4680ff]' : 'text-gray-500 hover:bg-gray-50 hover:text-[#4680ff]' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-6 py-3.5 rounded-xl transition-all font-semibold {{ request()->routeIs('products.*') ? 'bg-blue-50 text-[#4680ff]' : 'text-gray-500 hover:bg-gray-50 hover:text-[#4680ff]' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                    </svg>
                    Products
                </a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="lg:ml-72 min-h-screen transition-all duration-300">
            <!-- Top Header -->
            <header class="h-16 bg-white/80 backdrop-blur-md sticky top-0 z-40 flex items-center justify-between px-4 lg:px-8 border-b border-gray-100">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="p-2 hover:bg-gray-100 rounded-lg lg:hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="relative hidden sm:block">
                        <input type="text" placeholder="Search..." class="bg-gray-50 border border-transparent focus:border-blue-100 rounded-xl px-4 py-2 text-sm w-48 md:w-80 focus:ring-2 focus:ring-blue-100/50 outline-none transition-all" />
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button class="p-2 text-gray-400 hover:text-[#4680ff] transition-colors relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <div class="w-8 h-8 rounded-full overflow-hidden border border-gray-100 cursor-pointer hover:opacity-80 transition-opacity">
                         <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4680ff&color=fff" />
                    </div>
                </div>
            </header>

            <main class="w-full">
                @if(isset($header))
                    <div class="px-4 lg:px-8 pt-8">
                        {{ $header }}
                    </div>
                @endif
                <div class="px-4 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
