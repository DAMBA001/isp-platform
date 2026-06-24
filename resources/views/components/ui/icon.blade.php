@props(['name', 'class' => 'h-5 w-5'])
@php $paths = [
    'dashboard' => 'M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z',
    'sites' => 'M3 21V3h12v18h-4v-6H7v6H3Zm14-10v10h4V11h-4ZM6 6v3h2V6H6Zm0 6v3h2v-3H6Zm5-6v3h2V6h-2Z',
    'router' => 'M4 7h16v10H4V7Zm2 2v6h12V9H6Zm2 2h2v2H8v-2Zm4 0h4v2h-4v-2ZM2 19h20v2H2v-2Z',
    'wifi' => 'M12 21a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm0-6c-2.2 0-4.2.9-5.7 2.3l1.4 1.4A6 6 0 0 1 12 17c1.7 0 3.2.7 4.3 1.7l1.4-1.4A8 8 0 0 0 12 15Zm0-6c-3.9 0-7.4 1.6-9.9 4.1l1.4 1.4A12 12 0 0 1 12 11c3.3 0 6.3 1.3 8.5 3.5l1.4-1.4A14 14 0 0 0 12 9Z',
    'network' => 'M5 3a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm14 12a3 3 0 1 1 0 6 3 3 0 0 1 0-6ZM5 15a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm1-6v6m1 3h9M8 6h8v9',
    'scan' => 'M12 3a9 9 0 1 0 9 9h-2a7 7 0 1 1-7-7V3Zm1 4h-2v6l5 3 1-1.7-4-2.3V7Z',
    'fault' => 'M12 2 1 21h22L12 2Zm1 15h-2v-2h2v2Zm0-4h-2V9h2v4Z',
    'bell' => 'M18 16v-5a6 6 0 0 0-5-5.9V4a1 1 0 1 0-2 0v1.1A6 6 0 0 0 6 11v5l-2 2v1h16v-1l-2-2Zm-6 6a2.5 2.5 0 0 0 2.4-2h-4.8A2.5 2.5 0 0 0 12 22Z',
    'report' => 'M6 2h9l5 5v15H6V2Zm8 1.5V8h4.5L14 3.5ZM9 12h6v2H9v-2Zm0 4h6v2H9v-2Z',
    'billing' => 'M3 5h18v14H3V5Zm2 4h14V7H5v2Zm0 6h5v2H5v-2Z',
    'team' => 'M16 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 1c-2.7 0-8 1.4-8 4v3h16v-3c0-2.6-5.3-4-8-4ZM8 14c-2.3 0-7 1.2-7 3.5V20h5v-3c0-1.2.6-2.2 1.6-3Z',
    'shield' => 'M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5l-8-3Zm-1 14-4-4 1.4-1.4L11 13.2l4.6-4.6L17 10l-6 6Z',
    'health' => 'M3 12h4l2-5 4 10 2-5h6v2h-5l-3 7-4-10-1 3H-5v-2Z',
]; @endphp
<svg {{ $attributes->merge(['class' => $class, 'viewBox' => '0 0 24 24', 'fill' => 'currentColor', 'aria-hidden' => 'true']) }}><path d="{{ $paths[$name] ?? $paths['dashboard'] }}" /></svg>
