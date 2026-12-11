@props(['title', 'description' => null])

<div class="mb-8">
    <h1 class="text-3xl font-semibold tracking-tight">{{ $title }}</h1>
    @if ($description)
        <p class="mt-2 text-slate-600">{{ $description }}</p>
    @endif
</div>
