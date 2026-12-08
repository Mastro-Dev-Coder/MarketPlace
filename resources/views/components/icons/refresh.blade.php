@props(['class' => 'h-5 w-5'])
<svg xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6 2.74" />
    <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6-2.74" />
    <path d="M12 8v4l2 2" />
</svg>