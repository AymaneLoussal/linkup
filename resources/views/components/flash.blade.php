@php
    $status = session('status');
    // Breeze sets machine keys that its own forms render inline.
    $show = $status && ! in_array($status, ['profile-updated', 'password-updated', 'verification-link-sent'], true);
@endphp
@if ($show)
    <div x-data="{ open: true }" x-show="open" x-init="setTimeout(() => open = false, 5000)"
         role="status"
         class="mx-auto mb-6 flex max-w-2xl items-center justify-between gap-4 rounded-2xl bg-ink px-5 py-3 text-sm font-bold text-white shadow-lift">
        <span>{{ $status }}</span>
        <button type="button" @click="open = false" class="rounded-full px-2 text-white/70 hover:text-white" aria-label="Dismiss">✕</button>
    </div>
@endif
