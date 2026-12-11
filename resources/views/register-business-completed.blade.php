<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Business Registration Submitted</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-white px-5 py-16 text-slate-900 sm:px-8">
        <main class="mx-auto max-w-[1480px]">
            <section class="mx-auto max-w-2xl border border-slate-200 p-8 sm:p-12">
                <p class="text-sm font-medium text-slate-600">Business registration</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Registration submitted</h1>
                <p class="mt-5 leading-7 text-slate-700">
                    Your spa business registration has been submitted for verification. We’ll review the business details and documents provided.
                </p>
                <p class="mt-3 leading-7 text-slate-700">
                    Your verification status is <strong>Pending</strong>. Please check your account email for updates.
                </p>
                <a href="/" class="mt-8 inline-flex rounded-md border border-slate-900 bg-slate-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                    Return to home
                </a>
            </section>
        </main>
    </body>
</html>
