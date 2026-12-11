<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title') · Admin</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-white text-slate-900">
        <div class="min-h-screen lg:flex">
            <x-admin.sidebar />

            <div class="min-w-0 flex-1">
                <header class="border-b border-slate-200 px-5 py-4 sm:px-8">
                    <div class="mx-auto flex max-w-[1480px] items-center justify-end">
                        <p class="text-sm text-slate-600">{{ auth()->user()->name }}</p>
                    </div>
                </header>

                <main class="mx-auto max-w-[1480px] px-5 py-8 sm:px-8 lg:py-12">
                    @if (session('status'))
                        <p role="status" class="mb-6 border border-slate-200 px-4 py-3 text-sm">{{ session('status') }}</p>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
