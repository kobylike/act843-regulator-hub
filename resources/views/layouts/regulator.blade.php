<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Regulator Hub') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }

        @media (min-width: 1024px) {
            .sidebar-transition {
                transform: translateX(0) !important;
            }
        }
    </style>
</head>

<body class="bg-slate-100 font-sans antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">
        @livewire('partials.sidebar')
        <div class="flex-1 flex flex-col overflow-y-auto">
            @livewire('partials.navbar')
            <main class="flex-1 p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Disable Livewire's Echo integration --}}
    <script>
        window.Livewire = window.Livewire || {};
        window.Livewire.echoListeners = [];
        window.Echo = false;
    </script>

    @livewireScripts

    {{-- Suppress the false positive Promise error --}}
    <script>
        (function () {
            const targetError = 'listener indicated an asynchronous response';
            window.addEventListener('error', function (e) {
                if (e.message && e.message.includes(targetError)) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('[Supressed] Livewire false positive error');
                    return false;
                }
            });
            window.addEventListener('unhandledrejection', function (e) {
                if (e.reason && e.reason.message && e.reason.message.includes(targetError)) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('[Supressed] Livewire false positive Promise rejection');
                    return false;
                }
            });
        })();
    </script>

    @stack('scripts')
</body>

</html>