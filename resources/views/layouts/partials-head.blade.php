{{-- Shared <head> contents + window.PR bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Gráfica — Impressão & Pedidos</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors print/react src/data + stores).
    window.PR = {
        stages: @json(\App\Support\PrData::stages()),
        activeStages: @json(\App\Support\PrData::activeStages()),
        categories: @json(\App\Support\PrData::categories()),
        quoteStatuses: @json(\App\Support\PrData::quoteStatuses()),
        products: @json(\App\Support\PrData::products()),
        clients: @json(\App\Support\PrData::clients()),
        orders: @json(\App\Support\PrData::orders()),
        quotes: @json(\App\Support\PrData::quotes()),
        periodSeries: @json(\App\Support\PrData::periodSeries()),
        bestSellers: @json(\App\Support\PrData::bestSellers()),
        categoryDistribution: @json(\App\Support\PrData::categoryDistribution()),
        user: @json(session('user')),
    };
</script>
@stack('head')
