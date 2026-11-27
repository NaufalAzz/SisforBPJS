@props(['name'])

@php
    $icons = [
        'dashboard' => 'layout-dashboard',
        'user' => 'user-round',
        'users' => 'users-round',
        'building' => 'building-2',
        'briefcase' => 'briefcase-business',
        'badge' => 'badge-check',
        'tags' => 'tags',
        'wallet' => 'wallet',
        'heart' => 'heart',
        'file-warning' => 'file-warning',
        'arrow-up' => 'arrow-up-right',
        'hospital' => 'hospital',
        'receipt' => 'receipt-text',
        'chart' => 'chart-no-axes-column-increasing',
        'log-out' => 'log-out',
    ];
@endphp

<i {{ $attributes->merge(['class' => 'lucide-icon', 'data-lucide' => $icons[$name] ?? 'circle']) }} aria-hidden="true"></i>
