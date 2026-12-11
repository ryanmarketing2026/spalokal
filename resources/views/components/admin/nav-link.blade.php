@props(['href', 'active' => false])

<a href="{{ $href }}" @class([
    'rounded-md px-3 py-2 transition',
    'bg-slate-100 font-medium text-slate-950' => $active,
    'text-slate-600 hover:bg-slate-50 hover:text-slate-950' => ! $active,
]) {{ $attributes }}>
    {{ $slot }}
</a>
