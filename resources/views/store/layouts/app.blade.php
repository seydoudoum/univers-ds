<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'Univers DS'))</title>

    <!-- Balises SEO de base -->
    <meta name="description" content="@yield('meta_description', 'Univers DS - Votre boutique multi-produits au Mali. Livraison rapide et sécurisée à Bamako. Achetez électronique, mode, maison et plus.')">
    <meta name="keywords" content="@yield('meta_keywords', 'boutique en ligne Mali, e-commerce Bamako, acheter en ligne Mali, livraison Bamako, Univers DS')">
    <meta name="author" content="Univers DS">
    
    <!-- Balises Open Graph (WhatsApp, Facebook) -->
    <meta property="og:title" content="@yield('og_title', config('app.name', 'Univers DS'))">
    <meta property="og:description" content="@yield('og_description', 'Votre boutique multi-produits au Mali. Livraison rapide et sécurisée.')">
    <meta property="og:image" content="@yield('og_image', asset('images/logo-univers-ds.png'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Univers DS">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', config('app.name', 'Univers DS'))">
    <meta name="twitter:description" content="@yield('og_description', 'Votre boutique multi-produits au Mali.')">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --brand-red: #DC2626; /* Rouge principal */
            --brand-red-hover: #B91C1C; /* Rouge plus foncé */
            --brand-black: #111111; /* Noir */
            --brand-light: #F8F9FA; /* Gris très clair */
            --brand-gray: #6B7280; /* Gris pour texte secondaire */
        }
        body { background-color: var(--brand-light); color: var(--brand-black); font-family: 'Inter', sans-serif; padding-bottom: 150px; }
        
        /* Couleurs de fond et texte */
        .bg-brand-black { background-color: var(--brand-black) !important; }
        .text-brand-black { color: var(--brand-black) !important; }
        .text-brand-red { color: var(--brand-red) !important; }
        .bg-brand-red { background-color: var(--brand-red) !important; }
        
        /* Boutons */
        .btn-brand-red { background-color: var(--brand-red); color: white; border: none; transition: all 0.3s ease; }
        .btn-brand-red:hover { background-color: var(--brand-red-hover); color: white; transform: translateY(-2px); }
        
        /* Hover des liens */
        .hover-text-brand-red:hover { color: var(--brand-red) !important; }

        /* --- ANIMATIONS GLOBALES --- */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
        .delay-1 { animation-delay: 0.2s; opacity: 0; }
        .delay-2 { animation-delay: 0.4s; opacity: 0; }
        .delay-3 { animation-delay: 0.6s; opacity: 0; }
        .delay-4 { animation-delay: 0.8s; opacity: 0; }

        /* --- CARTES PRODUITS PRO --- */
        .product-card-pro { border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid #eaeaea; }
        .product-card-pro:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
        .product-image-box { height: 220px; width: 100%; overflow: hidden; background-color: #f8f9fa; position: relative; }
        .product-image-box img { width: 100%; height: 100%; object-fit: cover; object-position: center; transition: transform 0.3s ease; }
        .product-card-pro:hover .product-image-box img { transform: scale(1.1); }

        /* --- CATÉGORIES --- */
        .category-card { transition: all 0.3s ease; cursor: pointer; border: 1px solid #eaeaea; border-radius: 12px; }
        .category-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(220, 38, 38, 0.15) !important; border-color: var(--brand-red) !important; }
        .category-card:hover .category-icon { transform: scale(1.2) rotate(5deg); color: var(--brand-red) !important; }
        .category-icon { transition: all 0.3s ease; }

        /* --- BANNIÈRES DE CONFIANCE COMPACTES --- */
        .trust-item { padding: 10px 5px; }
        .trust-item i { display: block; }
        @media (max-width: 768px) {
            .trust-item h6 { font-size: 0.75rem !important; }
            .trust-item small { font-size: 0.65rem !important; }
            .trust-item i { font-size: 1.5rem !important; }
        }

        /* --- BOUTONS FLOTTANTS --- */
        .float-btn { position: fixed; width: 60px; height: 60px; right: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #FFF; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 1000; text-decoration: none; transition: all 0.3s ease; }
        .float-btn:hover { color: #FFF; transform: scale(1.1); box-shadow: 0 6px 15px rgba(0,0,0,0.4); }
        .call-float { bottom: 110px; background-color: var(--brand-black); }
        .call-float:hover { background-color: #000; }
        .whatsapp-float { bottom: 30px; background-color: #25D366; }
        .whatsapp-float:hover { background-color: #128C7E; }

        /* --- ANIMATION TEXTE CARROUSEL --- */
        @keyframes textReveal { 0% { opacity: 0; transform: translateY(30px); } 100% { opacity: 1; transform: translateY(0); } }
        .carousel-caption h1, .carousel-caption p, .carousel-caption a { opacity: 0; transform: translateY(30px); }
        .carousel-caption.animated h1 { animation: textReveal 0.8s ease-out 0.2s forwards; }
        .carousel-caption.animated p { animation: textReveal 0.8s ease-out 0.5s forwards; }
        .carousel-caption.animated a { animation: textReveal 0.8s ease-out 0.8s forwards; }

        /* --- BANNIÈRE PROMOTIONS DÉFILANTE --- */
        .promo-scroll-wrapper { overflow: hidden; position: relative; }
        .promo-scroll-track { display: flex; gap: 15px; animation: scrollPromos 30s linear infinite; width: max-content; }
        .promo-scroll-track:hover { animation-play-state: paused; }
        .promo-card { min-width: 220px; max-width: 220px; background: #111; border-radius: 12px; overflow: hidden; border: 1px solid #333; transition: transform 0.3s ease; }
        .promo-card:hover { transform: scale(1.05); border-color: var(--brand-red); }
        .promo-image { height: 150px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .promo-image img { width: 100%; height: 100%; object-fit: cover; }
        @keyframes scrollPromos { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

        /* --- SLIDER FICHE PRODUIT --- */
        .slider-image { position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.5s ease; }
        .slider-image.active { opacity: 1; }
        .thumbnail-img { transition: all 0.2s ease; }
        .thumbnail-img:hover { opacity: 0.8; }

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 768px) {
            .float-btn { width: 50px; height: 50px; font-size: 22px; right: 20px; }
            .call-float { bottom: 90px; }
            .whatsapp-float { bottom: 20px; }
            
            .carousel-item img, .carousel-item video {
                height: 250px !important;
            }
            .carousel-caption h1 {
                font-size: 1.5rem !important;
            }
            .carousel-caption p {
                font-size: 0.9rem !important;
            }
        }
    </style>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-1N6FFMKEP0"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-1N6FFMKEP0');
    </script>
</head>
<body>
    <div class="d-flex flex-column min-vh-100">
        @include('store.partials.header')
        <main class="flex-grow-1">@yield('content')</main>
        @include('store.partials.footer')
    </div>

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
    
    <!-- PILE DE SCRIPTS POUR LES PAGES SPÉCIFIQUES -->
    @stack('scripts')
</body>
</html>