@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <x-admin.page-heading title="Dashboard" description="Overview of registered businesses and users." />

    <section aria-label="Platform totals" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card label="Registered spas" :value="$spaCount" />
        <x-admin.stat-card label="Pending approvals" :value="$pendingSpaCount" />
        <x-admin.stat-card label="Approved spas" :value="$approvedSpaCount" />
        <x-admin.stat-card label="Customer and business users" :value="$userCount" />
    </section>

    <section class="mt-10 grid gap-4 md:grid-cols-2">
        <a href="{{ route('admin.spa-approvals') }}" class="border border-slate-200 p-6 transition hover:border-slate-500">
            <h2 class="text-lg font-semibold">Spa Approval</h2>
            <p class="mt-2 text-sm text-slate-600">Review business registrations and update their verification status.</p>
        </a>
        <a href="{{ route('admin.users') }}" class="border border-slate-200 p-6 transition hover:border-slate-500">
            <h2 class="text-lg font-semibold">Users</h2>
            <p class="mt-2 text-sm text-slate-600">View customer and business accounts.</p>
        </a>
    </section>
@endsection
