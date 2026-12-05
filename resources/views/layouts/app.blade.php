<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Univers DS') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --brand-black: #2D6A4F; --brand-green: #111111; --brand-light: #F4F7F6; }
        body { background-color: var(--brand-light); font-family: 'Inter', sans-serif; padding-bottom: 150px; }
        .bg-brand-black { background-color: var(--brand-black) !important; }
        .text-brand-black { color: var(--brand-black) !important; }
        .text-brand-green { color: var(--brand-green) !important; }
        .bg-brand-green { background-color: var(--brand-green) !important; }
        .btn-brand-green { background-color: var(--brand-green); color: white; border: none; transition: all 0.3s ease; }
        .btn-brand-green:hover { background-color: #000; color: white; transform: translateY(-2px); }
        
        /* Animations */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
        .delay-1 { animation-delay: 0.2s; opacity: 0; }
        .delay-2 { animation-delay: 0.4s; opacity: 0; }
        .delay-3 { animation-delay: 0.6s; opacity: 0; }
        .delay-4 { animation-delay: 0.8s; opacity: 0; }
        
        .category-card { transition: all 0.3s ease; cursor: pointer; border: 1px solid #eaeaea; border-radius: 12px; }
        .category-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(45, 106, 79, 0.15) !important; border-color: var(--brand-black) !important; }
        .category-card:hover .category-icon { transform: scale(1.2) rotate(5deg); color: var(--brand-black) !important; }
        .category-icon { transition: all 0.3s ease; }
        
        .product-card { transition: all 0.3s ease; border-radius: 12px; overflow: hidden; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
        .product-image-wrapper { transition: transform 0.3s ease; border-bottom: 1px solid #f0f0f0; }
        .product-card:hover .product-image-wrapper img { transform: scale(1.05); }

        .float-btn { position: fixed; width: 60px; height: 60px; right: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #FFF; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 1000; text-decoration: none; transition: all 0.3s ease; }
        .float-btn:hover { color: #FFF; transform: scale(1.1); }
        .call-float { bottom: 110px; background-color: var(--brand-green); }
        .whatsapp-float { bottom: 30px; background-color: #25d366; }

        @keyframes textReveal { 0% { opacity: 0; transform: translateY(30px); } 100% { opacity: 1; transform: translateY(0); } }
        .carousel-caption h1, .carousel-caption p, .carousel-caption a { opacity: 0; transform: translateY(30px); }
        .carousel-caption.animated h1 { animation: textReveal 0.8s ease-out 0.2s forwards; }
        .carousel-caption.animated p { animation: textReveal 0.8s ease-out 0.5s forwards; }
        .carousel-caption.animated a { animation: textReveal 0.8s ease-out 0.8s forwards; }

        @media (max-width: 768px) { .float-btn { width: 50px; height: 50px; font-size: 22px; right: 20px; } .call-float { bottom: 90px; } .whatsapp-float { bottom: 20px; } }
    </style>
</head>
<body>
    <div class="d-flex flex-column min-vh-100">
        @include('store.partials.header')
        <main class="flex-grow-1">@yield('content')</main>
        @include('store.partials.footer')
    </div>

    <!-- Boutons flottants uniquement sur le site public -->
    @if(!request()->is('admin*'))
        <a href="tel:{{ \App\Models\Setting::get('phone', '+223 83 68 03 19') }}" class="float-btn call-float" title="Appeler">
            <i class="fas fa-phone"></i>
        </a>
        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp', '22352229523') }}?text=Bonjour%20Univers%20DS" target="_blank" class="float-btn whatsapp-float" title="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) { return new bootstrap.Tooltip(tooltipTriggerEl) })
    </script>
</body>
</html>