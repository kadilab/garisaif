<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $settings['site_description'] ?? 'Entreprise professionnelle de nettoyage.' }}">
    <meta name="keywords" content="nettoyage, propreté, voiture, canapé, tapis, maison, appartement, meubles, {{ $settings['site_name'] ?? 'GARI SAFI' }}">
    <title>@yield('title', ($settings['site_name'] ?? 'GARI SAFI') . ' - Nettoyage Professionnel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: {{ $settings['primary_color'] ?? '#0d6efd' }};
            --primary-dark: {{ $settings['primary_color'] ?? '#0d6efd' }};
            --green: {{ $settings['secondary_color'] ?? '#198754' }};
            --green-light: #d1e7dd;
            --dark: {{ $settings['dark_color'] ?? '#1a237e' }};
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; }

        /* Navbar */
        .navbar-brand { font-weight: 800; font-size: 1.5rem; }
        .navbar-brand span { color: var(--green); }
        .navbar { transition: all 0.3s; }
        .navbar.scrolled { background: #fff !important; box-shadow: 0 2px 20px rgba(0,0,0,0.1); }
        .nav-link { font-weight: 500; padding: 8px 16px !important; transition: color 0.3s; }
        .nav-link:hover, .nav-link.active { color: var(--primary) !important; }
        .nav-pills .nav-link.active { background-color: var(--primary) !important; color: #fff !important; }
        .nav-pills .nav-link:not(.active) { color: var(--dark); }
        .nav-pills .nav-link:not(.active):hover { background-color: color-mix(in srgb, var(--primary) 10%, white); color: var(--primary) !important; }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, color-mix(in srgb, var(--dark) 85%, transparent), color-mix(in srgb, var(--primary) 75%, transparent)), url('https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=1920') center/cover;
            min-height: 100vh; display: flex; align-items: center; color: #fff; position: relative;
        }
        .hero-section::after {
            content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 80px;
            background: linear-gradient(transparent, #fff);
        }
        .hero-badge { background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 50px; display: inline-block; margin-bottom: 20px; }

        /* Section styles */
        .section-title { position: relative; display: inline-block; margin-bottom: 40px; }
        .section-title::after { content: ''; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 60px; height: 3px; background: var(--green); border-radius: 3px; }
        .section-padding { padding: 80px 0; }

        /* Cards */
        .service-card {
            border: none; border-radius: 16px; overflow: hidden; transition: all 0.4s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .service-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        .service-card .card-img-top { height: 220px; object-fit: cover; }
        .service-icon { width: 60px; height: 60px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }

        /* Gallery */
        .gallery-item { border-radius: 12px; overflow: hidden; position: relative; cursor: pointer; }
        .gallery-item img { transition: transform 0.5s; }
        .gallery-item:hover img { transform: scale(1.1); }
        .gallery-overlay {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(13,110,253,0.5); opacity: 0; transition: opacity 0.3s;
            display: flex; align-items: center; justify-content: center; color: #fff;
        }
        .gallery-item:hover .gallery-overlay { opacity: 1; }

        /* CTA */
        .cta-section {
            background: linear-gradient(135deg, var(--dark), var(--primary));
            color: #fff; padding: 60px 0;
        }

        /* Footer */
        .footer { background: #111827; color: #9ca3af; padding: 60px 0 20px; }
        .footer h5 { color: #fff; font-weight: 700; margin-bottom: 20px; }
        .footer a { color: #9ca3af; text-decoration: none; transition: color 0.3s; }
        .footer a:hover { color: var(--primary); }
        .footer-bottom { border-top: 1px solid #374151; padding-top: 20px; margin-top: 40px; }

        /* WhatsApp Button */
        .whatsapp-float {
            position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px;
            background: #25d366; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.8rem; box-shadow: 0 5px 20px rgba(37,211,102,0.4);
            z-index: 999; transition: transform 0.3s; text-decoration: none;
        }
        .whatsapp-float:hover { transform: scale(1.1); color: #fff; }

        /* Animations */
        .fade-in { opacity: 0; transform: translateY(30px); transition: all 0.6s; }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        /* Form */
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 3px rgba(13,110,253,0.15); border-color: var(--primary); }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--dark), var(--primary));
            padding: 120px 0 60px; color: #fff; text-align: center;
        }
        .page-header h1 { font-weight: 800; }

        /* Stats */
        .stat-item { text-align: center; padding: 20px; }
        .stat-item h2 { font-weight: 800; color: var(--primary); font-size: 2.5rem; }

        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary); border-color: var(--primary); filter: brightness(0.9); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-success { background: var(--green); border-color: var(--green); }
        .btn-success:hover { background: var(--green); border-color: var(--green); filter: brightness(0.9); }
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }

        @media (max-width: 768px) {
            .hero-section { min-height: 80vh; }
            .hero-section h1 { font-size: 2rem; }
            .section-padding { padding: 50px 0; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                @if(!empty($settings['logo']))
                    <img src="{{ asset('storage/' . $settings['logo']) }}" alt="{{ $settings['site_name'] ?? 'GARI SAFI' }}" height="40">
                @else
                    <i class="fas fa-broom text-primary me-2"></i>{{ $settings['site_name'] ?? 'GARI SAFI' }}
                @endif
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active text-primary' : '' }}" href="{{ route('home') }}">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active text-primary' : '' }}" href="{{ route('about') }}">À propos</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active text-primary' : '' }}" href="{{ route('services') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active text-primary' : '' }}" href="{{ route('gallery') }}">Galerie</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active text-primary' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-primary rounded-pill px-4" href="{{ route('reservation.create') }}">
                            <i class="fas fa-calendar-check me-1"></i> Réserver
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5>
                        @if(!empty($settings['footer_logo']))
                            <img src="{{ asset('storage/' . $settings['footer_logo']) }}" alt="{{ $settings['site_name'] ?? 'GARI SAFI' }}" height="40" class="mb-2">
                        @elseif(!empty($settings['logo']))
                            <img src="{{ asset('storage/' . $settings['logo']) }}" alt="{{ $settings['site_name'] ?? 'GARI SAFI' }}" height="40" class="mb-2">
                        @else
                            <i class="fas fa-broom me-2 text-primary"></i>{{ $settings['site_name'] ?? 'GARI SAFI' }}
                        @endif
                    </h5>
                    <p>{{ $settings['site_description'] ?? 'Entreprise professionnelle de nettoyage. Nous offrons des services de qualité supérieure pour votre maison, votre voiture et vos meubles.' }}</p>
                    <div class="d-flex gap-3 mt-3">
                        @if(!empty($settings['facebook']))
                            <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener"><i class="fab fa-facebook fa-lg"></i></a>
                        @endif
                        @if(!empty($settings['instagram']))
                            <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener"><i class="fab fa-instagram fa-lg"></i></a>
                        @endif
                        @if(!empty($settings['tiktok']))
                            <a href="{{ $settings['tiktok'] }}" target="_blank" rel="noopener"><i class="fab fa-tiktok fa-lg"></i></a>
                        @endif
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5>Liens rapides</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}">Accueil</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}">À propos</a></li>
                        <li class="mb-2"><a href="{{ route('services') }}">Services</a></li>
                        <li class="mb-2"><a href="{{ route('gallery') }}">Galerie</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h5>Nos services</h5>
                    <ul class="list-unstyled">
                        @foreach(\App\Models\Service::where('is_active',true)->take(6)->get() as $srv)
                            <li class="mb-2"><a href="{{ route('service.detail', $srv->slug) }}">{{ $srv->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h5>Contact</h5>
                    @if(!empty($settings['phone']))
                        <p class="mb-2"><i class="fas fa-phone me-2 text-primary"></i>{{ $settings['phone'] }}</p>
                    @endif
                    @if(!empty($settings['email']))
                        <p class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i>{{ $settings['email'] }}</p>
                    @endif
                    @if(!empty($settings['address']))
                        <p class="mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i>{{ $settings['address'] }}</p>
                    @endif
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p class="mb-0">&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'GARI SAFI' }}. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    @if(!empty($settings['whatsapp']))
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp']) }}" class="whatsapp-float" target="_blank" rel="noopener" aria-label="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Fade in animation on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    </script>
    @yield('scripts')
</body>
</html>
