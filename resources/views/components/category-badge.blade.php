@props(['category' => null])

@if ($category)
    <span {{ $attributes->merge(['class' => 'badge ' . $category->badgeClasses()]) }}>
        {{ $category->name }}
    </span>
@endif
