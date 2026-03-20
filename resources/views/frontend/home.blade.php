@extends('frontend.layouts.app')
@section('title', ($settings['site_name'] ?? 'GARI SAFI') . ' - Nettoyage Professionnel')

@section('content')
<!-- Hero Section -->
<section class="hero-section" @if(!empty($settings['hero_image'])) style="background: linear-gradient(135deg, color-mix(in srgb, var(--dark) 85%, transparent), color-mix(in srgb, var(--primary) 75%, transparent)), url('{{ asset('storage/' . $settings['hero_image']) }}') center/cover;" @endif>
    <div class="container position-relative" style="z-index:2">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="hero-badge animate__animated animate__fadeInDown">
                    <i class="fas fa-star text-warning me-2"></i>{{ $settings['hero_badge'] ?? 'Entreprise professionnelle de nettoyage' }}
                </div>
                <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInUp">
                    {{ $settings['hero_title'] ?? "Votre espace mérite d'être impeccable" }}
                </h1>
                <p class="lead mb-4 opacity-75 animate__animated animate__fadeInUp animate__delay-1s" style="max-width:600px">
                    {{ $settings['hero_subtitle'] ?? ($settings['site_name'] ?? 'GARI SAFI') . ' offre des services de nettoyage professionnel pour voitures, maisons, appartements, canapés, tapis et meubles. Nous venons chez vous ou vous venez chez nous !' }}
                </p>
                <div class="d-flex gap-3 flex-wrap animate__animated animate__fadeInUp animate__delay-1s">
                    <a href="{{ route('reservation.create') }}" class="btn btn-lg btn-success rounded-pill px-4">
                        <i class="fas fa-calendar-check me-2"></i>Réserver un service
                    </a>
                    <a href="{{ route('services') }}" class="btn btn-lg btn-outline-light rounded-pill px-4">
                        <i class="fas fa-arrow-right me-2"></i>Nos services
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 fade-in">
                <div class="stat-item">
                    <h2>500+</h2>
                    <p class="text-muted">Clients satisfaits</p>
                </div>
            </div>
            <div class="col-md-3 col-6 fade-in">
                <div class="stat-item">
                    <h2>6+</h2>
                    <p class="text-muted">Services proposés</p>
                </div>
            </div>
            <div class="col-md-3 col-6 fade-in">
                <div class="stat-item">
                    <h2>100%</h2>
                    <p class="text-muted">Satisfaction garantie</p>
                </div>
            </div>
            <div class="col-md-3 col-6 fade-in">
                <div class="stat-item">
                    <h2>24/7</h2>
                    <p class="text-muted">Disponibilité</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding bg-light" id="services">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title">Nos Services</h2>
            <p class="text-muted mt-4">Des solutions de nettoyage professionnelles pour tous vos besoins</p>
        </div>
        <div class="row g-4">
            @foreach($services as $service)
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="card service-card h-100">
                    @if($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top" alt="{{ $service->name }}">
                    @else
                        <div class="card-img-top d-flex align-items-center justify-content-center" style="height:220px; background: color-mix(in srgb, var(--primary) 10%, white);">
                            <i class="{{ $service->icon ?? 'fas fa-broom' }} fa-3x" style="color: var(--primary);"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="service-icon me-3" style="background: color-mix(in srgb, var(--primary) 10%, white); color: var(--primary);">
                                <i class="{{ $service->icon ?? 'fas fa-broom' }}"></i>
                            </div>
                            <h5 class="card-title fw-bold mb-0">{{ $service->name }}</h5>
                        </div>
                        <p class="card-text text-muted">{{ $service->short_description ?? Str::limit($service->description, 100) }}</p>
                        @if($service->price)
                            <p class="fw-bold text-primary mb-2">
                                {{ $service->price_label ?? '' }} {{ number_format($service->price, 0) }} FC
                            </p>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="{{ route('service.detail', $service->slug) }}" class="btn btn-outline-primary rounded-pill w-100">
                            En savoir plus <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 fade-in">
                <h2 class="fw-bold mb-4">Pourquoi choisir <span class="text-primary">{{ $settings['site_name'] ?? 'GARI SAFI' }}</span> ?</h2>
                <div class="d-flex mb-4">
                    <div class="service-icon me-3 flex-shrink-0" style="background: color-mix(in srgb, var(--green) 10%, white); color: var(--green);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold">Professionnalisme</h5>
                        <p class="text-muted">Une équipe formée et expérimentée pour des résultats impeccables.</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="service-icon me-3 flex-shrink-0" style="background: color-mix(in srgb, var(--primary) 10%, white); color: var(--primary);">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold">Service à domicile</h5>
                        <p class="text-muted">Nos équipes se déplacent chez vous. Vous pouvez aussi venir sur place !</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="service-icon me-3 flex-shrink-0" style="background: rgba(255,193,7,0.1); color: #ffc107;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold">Produits de qualité</h5>
                        <p class="text-muted">Nous utilisons des produits professionnels respectueux de vos biens.</p>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="service-icon me-3 flex-shrink-0" style="background: rgba(13,202,240,0.1); color: #0dcaf0;">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold">Prix compétitifs</h5>
                        <p class="text-muted">Des tarifs justes et transparents pour tous les budgets.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 fade-in">
                <div class="position-relative">
                    @if(!empty($settings['guarantee_image']))
                        <div class="rounded-4 overflow-hidden position-relative" style="min-height: 350px;">
                            <img src="{{ asset('storage/' . $settings['guarantee_image']) }}" class="w-100 h-100" style="object-fit:cover; min-height:350px;" alt="{{ $settings['guarantee_title'] ?? 'Résultat garanti' }}">
                            <div class="position-absolute bottom-0 start-0 end-0 p-4 text-white" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                                <h3 class="fw-bold">{{ $settings['guarantee_title'] ?? 'Résultat garanti' }}</h3>
                                <p class="mb-3 opacity-75">{{ $settings['guarantee_text'] ?? 'Satisfaction complète ou nous revenons gratuitement !' }}</p>
                                <a href="{{ route('reservation.create') }}" class="btn btn-success btn-lg rounded-pill px-4">
                                    <i class="fas fa-calendar-check me-2"></i>Réserver maintenant
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="bg-primary rounded-4 p-4 text-white text-center" style="background: linear-gradient(135deg, var(--primary), var(--green)) !important;">
                            <i class="fas fa-broom fa-4x mb-3 opacity-75"></i>
                            <h3 class="fw-bold">{{ $settings['guarantee_title'] ?? 'Résultat garanti' }}</h3>
                            <p class="mb-4 opacity-75">{{ $settings['guarantee_text'] ?? 'Satisfaction complète ou nous revenons gratuitement !' }}</p>
                            <a href="{{ route('reservation.create') }}" class="btn btn-light btn-lg rounded-pill px-4">
                                <i class="fas fa-calendar-check me-2"></i>Réserver maintenant
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
@if($gallery->count() > 0)
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title">Notre Galerie</h2>
            <p class="text-muted mt-4">Découvrez nos réalisations</p>
        </div>
        <div class="row g-3">
            @foreach($gallery as $item)
            <div class="col-md-4 col-6 fade-in">
                <div class="gallery-item">
                    <img src="{{ asset('storage/' . $item->file_path) }}" class="w-100" style="height:250px;object-fit:cover" alt="{{ $item->title }}">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus fa-2x"></i>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('gallery') }}" class="btn btn-outline-primary rounded-pill px-4">
                Voir toute la galerie <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Prêt pour un nettoyage professionnel ?</h2>
        <p class="lead opacity-75 mb-4">Contactez-nous dès aujourd'hui et obtenez un devis gratuit</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('reservation.create') }}" class="btn btn-success btn-lg rounded-pill px-4">
                <i class="fas fa-calendar-check me-2"></i>Réserver un service
            </a>
            <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                <i class="fas fa-phone me-2"></i>Nous contacter
            </a>
        </div>
    </div>
</section>
@endsection
