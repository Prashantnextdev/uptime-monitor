<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Uptime Monitor</title>

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                body { font-family: Arial, sans-serif; }
            </style>
        @endif
    </head>
    <body>
        <div id="app"></div>

        @if (!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot')))
            <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
            <script>
                // Fallback for development without Vite
                const { createApp } = Vue;
                createApp({
                    template: '<div id="app" class="min-h-screen bg-gray-100 py-8"><div class="max-w-4xl mx-auto px-4"><h1 class="text-3xl font-bold text-center mb-8">Uptime Monitor</h1><p class="text-center">Please run <code>npm run dev</code> to start the development server.</p></div></div>'
                }).mount('#app');
            </script>
        @endif
    </body>
</html>