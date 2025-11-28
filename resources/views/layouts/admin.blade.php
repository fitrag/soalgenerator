<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? \App\Models\Setting::get('site_title', 'AI Exam Generator') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        body {
            background-color: #0a0a0a;
            color: #e5e5e5;
        }
        
        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            padding: 0.65rem 1rem;
            color: #737373;
            border-radius: 0.5rem;
            transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            font-size: 0.875rem;
            letter-spacing: -0.01em;
        }
        
        .sidebar-link:hover {
            color: #fafafa;
            background-color: rgba(255, 255, 255, 0.04);
        }
        
        .sidebar-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        
        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: linear-gradient(to bottom, #ffffff, #a1a1aa);
            border-radius: 0 2px 2px 0;
        }
        
        .sidebar-link svg {
            width: 1.25rem;
            height: 1.25rem;
            margin-right: 0.75rem;
            opacity: 0.6;
            transition: opacity 0.15s;
        }
        
        .sidebar-link:hover svg,
        .sidebar-link.active svg {
            opacity: 1;
        }
        
        .main-content {
            background: linear-gradient(to bottom, #0a0a0a 0%, #111111 100%);
        }
    </style>
</head>
<body class="antialiased min-h-screen" x-data="{ sidebarOpen: false }">

    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false" 
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-black/80 backdrop-blur-sm lg:hidden"
         style="display: none;">
    </div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0a0a0a] border-r border-neutral-800/50 transition-transform duration-200 lg:translate-x-0 flex flex-col">
        
        <!-- Logo -->
        <div class="h-16 flex items-center px-6 border-b border-neutral-800/50">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-white flex items-center justify-center">
                    <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-semibold tracking-tight text-white">{{ \App\Models\Setting::get('site_title', 'ExamGen') }}</span>
                    <span class="text-[10px] text-neutral-500 font-medium">by MowardStudio</span>
                </div>
            </div>
        </div>
        <!-- Nav -->
        <nav class="flex-1 px-3 py-6 space-y-6 overflow-y-auto">
            <div>
                <p class="px-3 mb-2 text-[10px] font-bold text-neutral-600 uppercase tracking-wider">Menu</p>
                <div class="space-y-0.5">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        {{ __('Exam Generator') }}
                    </a>
                    <a href="{{ route('library') }}" class="sidebar-link {{ request()->routeIs('library') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        {{ __('Library') }}
                    </a>
                </div>
            </div>

            @if(auth()->user()->role === 'admin')
            <div>
                <p class="px-3 mb-2 text-[10px] font-bold text-neutral-600 uppercase tracking-wider">Admin</p>
                <div class="space-y-0.5">
                    <a href="{{ route('statistics') }}" class="sidebar-link {{ request()->routeIs('statistics') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        {{ __('Statistics') }}
                    </a>
                    <a href="{{ route('users') }}" class="sidebar-link {{ request()->routeIs('users') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        {{ __('Users') }}
                    </a>
                    <a href="{{ route('settings') }}" class="sidebar-link {{ request()->routeIs('settings') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ __('Settings') }}
                    </a>
                </div>
            </div>
            @endif
        </nav>

        <!-- User Profile -->
        <div class="p-3 border-t border-neutral-800/50 space-y-3">
            <!-- Language Switcher -->
            <div class="flex items-center justify-between px-2">
                <span class="text-xs font-medium text-neutral-500 uppercase tracking-wider">{{ __('Language') }}</span>
                <div class="flex items-center gap-1">
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-1 text-xs font-medium rounded {{ app()->getLocale() === 'en' ? 'bg-white text-black' : 'text-neutral-400 hover:text-white hover:bg-neutral-800' }} transition-colors">
                        EN
                    </a>
                    <a href="{{ route('lang.switch', 'id') }}" class="px-2 py-1 text-xs font-medium rounded {{ app()->getLocale() === 'id' ? 'bg-white text-black' : 'text-neutral-400 hover:text-white hover:bg-neutral-800' }} transition-colors">
                        ID
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-neutral-900/50 transition-colors cursor-pointer group">
                <div class="w-8 h-8 rounded-full bg-neutral-800 flex items-center justify-center text-xs font-medium text-neutral-400 group-hover:bg-neutral-700 group-hover:text-white transition-colors">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-neutral-200 group-hover:text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-neutral-500 truncate">{{ ucfirst(auth()->user()->role) }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-neutral-500 hover:text-red-400 transition-colors p-1" title="{{ __('Log Out') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="lg:ml-64 min-h-screen main-content">
        <!-- Mobile Header -->
        <header class="h-14 flex items-center justify-between px-4 border-b border-neutral-800/50 lg:hidden bg-[#0a0a0a]/80 backdrop-blur-md sticky top-0 z-30">
            <span class="text-base font-semibold tracking-tight text-white">{{ \App\Models\Setting::get('site_title', 'ExamGen') }}</span>
            <button @click="sidebarOpen = true" class="text-neutral-400 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </header>

        <!-- Content Area -->
        <main class="p-4 sm:p-6 lg:p-8">
            <div class="w-full">
                {{ $slot }}
            </div>
        </main>
    </div>

</body>
</html>
