@extends('admin.layout')

@section('title', 'Users')

@section('content')
    <x-admin.page-heading title="Users" description="Customer and business accounts registered on the platform." />

    <div class="overflow-x-auto border border-slate-200">
        <table class="w-full min-w-[700px] divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Full name</th>
                    <th scope="col" class="px-4 py-3 font-medium">Email</th>
                    <th scope="col" class="px-4 py-3 font-medium">Account type</th>
                    <th scope="col" class="px-4 py-3 font-medium">Registered</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-4 font-medium text-slate-900">{{ $user->name }}</td>
                        <td class="px-4 py-4">{{ $user->email }}</td>
                        <td class="px-4 py-4">{{ $user->is_admin ? 'Administrator' : 'Customer / business' }}</td>
                        <td class="px-4 py-4">{{ $user->created_at?->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-slate-600">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
@endsection
