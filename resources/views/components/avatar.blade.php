@props(['user', 'size' => 'md'])
@php
    $sizes = ['xs' => 'h-7 w-7 text-xs', 'sm' => 'h-9 w-9 text-sm', 'md' => 'h-11 w-11 text-base', 'lg' => 'h-16 w-16 text-xl', 'xl' => 'h-24 w-24 text-3xl'];
    $label = $user->username ?: $user->name;
    $initials = collect(preg_split('/[\s._-]+/', trim($user->name ?: $label)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('');
    $tones = ['bg-cobalt-100 text-cobalt-700', 'bg-marigold-100 text-marigold-700', 'bg-emerald-100 text-emerald-800', 'bg-rose-100 text-rose-800'];
    $tone = $tones[$user->id % count($tones)];
@endphp
@if ($user->profile_photo)
    <img src="{{ Storage::disk(config('filesystems.uploads'))->url($user->profile_photo) }}"
         alt="{{ $label }}"
         {{ $attributes->merge(['class' => "{$sizes[$size]} shrink-0 rounded-full object-cover ring-2 ring-white"]) }}>
@else
    <span role="img" aria-label="{{ $label }}"
          {{ $attributes->merge(['class' => "{$sizes[$size]} {$tone} shrink-0 inline-flex items-center justify-center rounded-full font-display font-bold ring-2 ring-white"]) }}>{{ $initials ?: '?' }}</span>
@endif
