@extends('frontend.layouts.app')
@section('title', 'À propos - ' . ($settings['site_name'] ?? 'GARI SAFI'))

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">À propos de nous</h1>
        <p class="lead opacity-75">Découvrez l'histoire et la mission de {{ $settings['site_name'] ?? 'GARI SAFI' }}</p>
    </div>
</div>

<!-- About Content -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 fade-in">
                <div class="bg-primary rounded-4 p-5 text-white" style="background: linear-gradient(135deg, var(--dark), var(--primary)) !important;">
                    <i class="fas fa-broom fa-3x mb-3 opacity-50"></i>
                    <h3 class="fw-bold">{{ $settings['site_name'] ?? 'GARI SAFI' }}</h3>
                    <p class="lead">Votre partenaire de confiance pour un environnement propre et sain.</p>
                    <hr class="border-white opacity-25">
                    <p class="opacity-75">
                        Depuis notre création, nous travaillons avec passion pour offrir des services de nettoyage de la plus haute qualité à nos clients.
                    </p>
                </div>
            </div>
            <div class="col-lg-6 fade-in">
                <h2 class="fw-bold mb-4">Notre Histoire</h2>
                <p class="text-muted mb-4">
                    {{ $settings['site_name'] ?? 'GARI SAFI' }} est née de la volonté d'offrir des services de nettoyage professionnel accessibles à tous. Notre équipe de professionnels passionnés s'engage chaque jour à transformer vos espaces et à redonner une nouvelle vie à vos biens.
                </p>
                <p class="text-muted mb-4">
                    Que ce soit pour le nettoyage de votre voiture, de votre maison, de vos canapés ou de vos tapis, nous mettons notre expertise et nos équipements professionnels à votre service. Nos équipes se déplacent chez vous, mais vous êtes aussi les bienvenus dans nos locaux.
                </p>
                <div class="d-flex gap-4">
                    <div class="text-center">
                        <h3 class="fw-bold text-primary">500+</h3>
                        <small class="text-muted">Clients</small>
                    </div>
                    <div class="text-center">
                        <h3 class="fw-bold text-success">6+</h3>
                        <small class="text-muted">Services</small>
                    </div>
                    <div class="text-center">
                        <h3 class="fw-bold text-warning">100%</h3>
                        <small class="text-muted">Satisfaction</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 fade-in">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="service-icon mb-3" style="background: color-mix(in srgb, var(--primary) 10%, white); color: var(--primary);">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h4 class="fw-bold">Notre Mission</h4>
                        <p class="text-muted">
                            Fournir des services de nettoyage d'excellence qui dépassent les attentes de nos clients. Nous nous engageons à maintenir des standards de qualité élevés tout en offrant des prix accessibles.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 fade-in">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="service-icon mb-3" style="background: color-mix(in srgb, var(--green) 10%, white); color: var(--green);">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h4 class="fw-bold">Notre Vision</h4>
                        <p class="text-muted">
                            Devenir la référence en matière de nettoyage professionnel dans notre région. Nous aspirons à être le premier choix de chaque famille et entreprise pour tous leurs besoins de nettoyage.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title">Pourquoi {{ $settings['site_name'] ?? 'GARI SAFI' }} ?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4 fade-in">
                <div class="text-center p-4">
                    <div class="service-icon mx-auto mb-3" style="background: color-mix(in srgb, var(--primary) 10%, white); color: var(--primary);">
                        <i class="fas fa-award"></i>
                    </div>
                    <h5 class="fw-bold">Expertise professionnelle</h5>
                    <p class="text-muted">Une équipe formée aux dernières techniques de nettoyage professionnel.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="text-center p-4">
                    <div class="service-icon mx-auto mb-3" style="background: color-mix(in srgb, var(--green) 10%, white); color: var(--green);">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h5 class="fw-bold">Produits écologiques</h5>
                    <p class="text-muted">Des produits respectueux de l'environnement et de votre santé.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="text-center p-4">
                    <div class="service-icon mx-auto mb-3" style="background: rgba(255,193,7,0.1); color: #ffc107;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5 class="fw-bold">Ponctualité</h5>
                    <p class="text-muted">Nous respectons les délais et arrivons toujours à l'heure convenue.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Faites confiance à {{ $settings['site_name'] ?? 'GARI SAFI' }}</h2>
        <p class="lead opacity-75 mb-4">Réservez votre service de nettoyage dès maintenant</p>
        <a href="{{ route('reservation.create') }}" class="btn btn-success btn-lg rounded-pill px-4">
            <i class="fas fa-calendar-check me-2"></i>Réserver un service
        </a>
    </div>
</section>
@endsection
