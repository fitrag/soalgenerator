<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ \App\Models\Setting::get('site_title', 'AI Exam Generator') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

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
        </style>
    </head>
    <body class="font-sans text-neutral-200 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#0a0a0a]">
            <div>
                <a href="/" wire:navigate class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-white">{{ \App\Models\Setting::get('site_title', 'ExamGen') }}</span>
                    <span class="text-xs text-neutral-500 font-medium -mt-1 mb-6">by MowardStudio</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-8 bg-neutral-900/30 border border-neutral-800 rounded-2xl shadow-sm overflow-hidden">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
