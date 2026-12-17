@props(['status' => null, 'statusId' => null, 'displayName' => null])

@php
    $label = $displayName ?? $status?->display_name ?? 'No status';
    $hasStatus = $statusId !== null ? true : ($status && $status->exists);

    if (! $hasStatus || strtolower($label) === 'no status') {
        $label = 'No status';
        $badgeClass = 'bg-secondary';
    } elseif (strtolower($label) === 'active') {
        $badgeClass = 'bg-success';
    } else {
        $badgeClass = 'bg-secondary';
    }
@endphp

<span {{ $attributes->merge(['class' => "badge {$badgeClass}"]) }}>
    {{ $label }}
</span>
