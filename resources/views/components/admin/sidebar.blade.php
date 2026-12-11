<aside class="flex w-full shrink-0 flex-col border-b border-slate-200 bg-white px-5 py-5 sm:px-8 lg:min-h-screen lg:w-64 lg:border-b-0 lg:border-r lg:px-5 lg:py-8">
    <a href="{{ route('admin.dashboard') }}" class="mb-5 text-lg font-semibold tracking-tight">Administration</a>

    <nav aria-label="Admin sidebar" class="flex flex-wrap gap-2 text-sm lg:flex-1 lg:flex-col lg:gap-1">
        <x-admin.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">Dashboard</x-admin.nav-link>
        <x-admin.nav-link href="{{ route('admin.spa-approvals') }}" :active="request()->routeIs('admin.spa-approvals')">Spa Approval</x-admin.nav-link>
        <x-admin.nav-link href="{{ route('admin.users') }}" :active="request()->routeIs('admin.users')">Users</x-admin.nav-link>
    </nav>

    <form method="POST" action="{{ route('admin.logout') }}" class="mt-4 border-t border-slate-200 pt-4 lg:mt-8">
        @csrf
        <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-950">Sign out</button>
    </form>
</aside>
