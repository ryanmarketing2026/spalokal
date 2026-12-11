@extends('admin.layout')

@section('title', 'Spa Approval')

@section('content')
    <x-admin.page-heading title="Spa Approval" description="Review spa business registrations and set their verification status." />

    <div class="overflow-x-auto border border-slate-200">
        <table class="w-full min-w-[900px] divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Business</th>
                    <th scope="col" class="px-4 py-3 font-medium">Owner / representative</th>
                    <th scope="col" class="px-4 py-3 font-medium">Location</th>
                    <th scope="col" class="px-4 py-3 font-medium">Email</th>
                    <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    <th scope="col" class="px-4 py-3 font-medium">Details</th>
                    <th scope="col" class="px-4 py-3 font-medium">Decision</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($spas as $spa)
                    <tr>
                        <td class="px-4 py-4">
                            <p class="font-medium text-slate-900">{{ $spa->business_name }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $spa->business_type }} · {{ $spa->business_contact_number }}</p>
                        </td>
                        <td class="px-4 py-4">{{ $spa->owner_name }}</td>
                        <td class="px-4 py-4">{{ $spa->city }}, {{ $spa->province }}</td>
                        <td class="px-4 py-4">{{ $spa->business_email }}</td>
                        <td class="px-4 py-4"><span class="inline-flex border border-slate-300 px-2 py-1 text-xs capitalize">{{ $spa->verification_status }}</span></td>
                        <td class="px-4 py-4">
                            <button type="button" data-open-dialog="spa-details-{{ $spa->id }}" class="rounded-md border border-slate-300 px-3 py-2 text-xs font-medium hover:bg-slate-50">View</button>
                            <dialog id="spa-details-{{ $spa->id }}" class="m-auto max-h-[90vh] w-[min(94vw,960px)] overflow-y-auto border border-slate-300 bg-white p-0 text-slate-900 shadow-xl backdrop:bg-slate-900/40">
                                <div class="flex items-start justify-between gap-6 border-b border-slate-200 px-6 py-5 sm:px-8">
                                    <div>
                                        <p class="text-sm text-slate-500">Spa business registration</p>
                                        <h2 class="mt-1 text-2xl font-semibold">{{ $spa->business_name }}</h2>
                                        <p class="mt-1 text-sm text-slate-600">Submitted {{ $spa->created_at?->format('M j, Y g:i A') }}</p>
                                    </div>
                                    <form method="dialog">
                                        <button type="submit" aria-label="Close details" class="rounded-md border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">Close</button>
                                    </form>
                                </div>

                                <div class="space-y-8 px-6 py-6 sm:px-8">
                                    <section>
                                        <h3 class="font-semibold">Business Information</h3>
                                        <dl class="mt-3 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                                            <div><dt class="text-xs text-slate-500">Registered Business Name</dt><dd class="mt-1">{{ $spa->business_name }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Business Type</dt><dd class="mt-1">{{ $spa->business_type }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Business Owner / Authorized Representative</dt><dd class="mt-1">{{ $spa->owner_name }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Business Contact Number</dt><dd class="mt-1">{{ $spa->business_contact_number }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Business Email</dt><dd class="mt-1">{{ $spa->business_email }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Verification Status</dt><dd class="mt-1 capitalize">{{ $spa->verification_status }}</dd></div>
                                        </dl>
                                    </section>

                                    <section class="border-t border-slate-200 pt-6">
                                        <h3 class="font-semibold">Account</h3>
                                        <dl class="mt-3 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                                            <div><dt class="text-xs text-slate-500">Full Name</dt><dd class="mt-1">{{ $spa->user?->name ?? '—' }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Account Email</dt><dd class="mt-1">{{ $spa->user?->email ?? '—' }}</dd></div>
                                        </dl>
                                    </section>

                                    <section class="border-t border-slate-200 pt-6">
                                        <h3 class="font-semibold">Business Location</h3>
                                        <dl class="mt-3 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                                            <div><dt class="text-xs text-slate-500">Region</dt><dd class="mt-1">{{ $spa->region }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Province</dt><dd class="mt-1">{{ $spa->province }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">City / Municipality</dt><dd class="mt-1">{{ $spa->city }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Complete Business Address</dt><dd class="mt-1">{{ $spa->address }}</dd></div>
                                            <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Google Maps Location</dt><dd class="mt-1">@if ($spa->google_maps_location)<a href="{{ $spa->google_maps_location }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">Open map location</a>@else — @endif</dd></div>
                                        </dl>
                                    </section>

                                    <section class="border-t border-slate-200 pt-6">
                                        <h3 class="font-semibold">Business Details</h3>
                                        <dl class="mt-3 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                                            <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Business Description</dt><dd class="mt-1 whitespace-pre-line">{{ $spa->description }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Number of Treatment Rooms</dt><dd class="mt-1">{{ $spa->treatment_rooms }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Operating Hours</dt><dd class="mt-1">{{ $spa->operating_hours }}</dd></div>
                                            <div>
                                                <dt class="text-xs text-slate-500">Business Logo</dt>
                                                <dd class="mt-1">@if ($spa->business_logo_path)<a href="{{ route('admin.spas.documents', [$spa, 'business_logo']) }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">View logo</a>@else Not provided @endif</dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs text-slate-500">Business Photos</dt>
                                                <dd class="mt-1">
                                                    @forelse ($spa->business_photo_paths ?? [] as $index => $path)
                                                        <a href="{{ route('admin.spas.documents', [$spa, 'business_photo', $index]) }}" target="_blank" rel="noopener noreferrer" class="mr-3 underline underline-offset-2">Photo {{ $index + 1 }}</a>
                                                    @empty
                                                        Not provided
                                                    @endforelse
                                                </dd>
                                            </div>
                                        </dl>
                                    </section>

                                    <section class="border-t border-slate-200 pt-6">
                                        <h3 class="font-semibold">Verification Documents</h3>
                                        <dl class="mt-3 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                                            <div><dt class="text-xs text-slate-500">DTI or SEC Registration</dt><dd class="mt-1"><a href="{{ route('admin.spas.documents', [$spa, 'dti_sec_registration']) }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">View document</a></dd></div>
                                            <div><dt class="text-xs text-slate-500">Mayor's / Business Permit</dt><dd class="mt-1"><a href="{{ route('admin.spas.documents', [$spa, 'business_permit']) }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">View document</a></dd></div>
                                            <div><dt class="text-xs text-slate-500">Owner / Representative ID</dt><dd class="mt-1"><a href="{{ route('admin.spas.documents', [$spa, 'owner_valid_id']) }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">View document</a></dd></div>
                                            <div>
                                                <dt class="text-xs text-slate-500">BIR Registration</dt>
                                                <dd class="mt-1">@if ($spa->bir_registration_path)<a href="{{ route('admin.spas.documents', [$spa, 'bir_registration']) }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">View document</a>@else Not provided @endif</dd>
                                            </div>
                                            <div class="sm:col-span-2">
                                                <dt class="text-xs text-slate-500">Additional Permits</dt>
                                                <dd class="mt-1">
                                                    @forelse ($spa->additional_permit_paths ?? [] as $index => $path)
                                                        <a href="{{ route('admin.spas.documents', [$spa, 'additional_permit', $index]) }}" target="_blank" rel="noopener noreferrer" class="mr-3 underline underline-offset-2">Permit {{ $index + 1 }}</a>
                                                    @empty
                                                        Not provided
                                                    @endforelse
                                                </dd>
                                            </div>
                                        </dl>
                                    </section>
                                </div>
                            </dialog>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.spas.status', $spa) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="verification_status" value="approved">
                                    <button type="submit" class="border border-slate-900 px-3 py-2 text-xs font-medium hover:bg-slate-900 hover:text-white">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.spas.status', $spa) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="verification_status" value="rejected">
                                    <button type="submit" class="border border-slate-300 px-3 py-2 text-xs font-medium hover:border-slate-700">Reject</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-600">No spa registrations have been submitted.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $spas->links() }}</div>

    <script>
        document.querySelectorAll('[data-open-dialog]').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById(button.dataset.openDialog)?.showModal();
            });
        });
    </script>
@endsection
