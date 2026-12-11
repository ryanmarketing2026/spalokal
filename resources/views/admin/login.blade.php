<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Sign In</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-white px-5 py-16 text-slate-900 sm:px-8">
        <main class="mx-auto max-w-[1480px]">
            <section class="mx-auto max-w-md">
                <h1 class="text-3xl font-semibold tracking-tight">Admin sign in</h1>
                <p class="mt-2 text-sm text-slate-600">Sign in with an administrator account.</p>

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus class="form-field">
                        @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="form-field">
                        @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-slate-900 focus:ring-slate-500">
                        Remember me
                    </label>
                    <button type="submit" class="w-full rounded-md border border-slate-900 bg-slate-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">Sign in</button>
                </form>
            </section>
        </main>
    </body>
</html>
