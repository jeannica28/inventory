<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'InventoryPro') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen">
        <div class="min-h-screen">
            @include('layouts.navigation')
            
            <div class="flex">
                @include('layouts.sidebar')
                
                <main class="flex-1 overflow-x-hidden">
                    @if (isset($header))
                        <header class="bg-gray-900/80 backdrop-blur-md border-b border-gray-800 sticky top-16 z-40">
                            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endif
                    
                    <div class="p-4 sm:p-6 lg:p-8">
                        <div class="max-w-7xl mx-auto">
                            @if (session('success'))
                                <div class="mb-4 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-lg">
                                    {{ session('success') }}
                                </div>
                            @endif
                            
                            @if (session('error'))
                                <div class="mb-4 bg-red-500/20 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg">
                                    {{ session('error') }}
                                </div>
                            @endif
                            
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>