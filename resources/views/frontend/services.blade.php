@extends('frontend.layouts.app')
@section('title', 'Nos Services - ' . ($settings['site_name'] ?? 'GARI SAFI'))

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Nos Services</h1>
        <p class="lead opacity-75">Des solutions de nettoyage professionnel pour tous vos besoins</p>
    </div>
</div>

<section class="section-padding">
    <div class="container">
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
                        <p class="card-text text-muted">{{ $service->short_description ?? Str::limit($service->description, 120) }}</p>
                        @if($service->price)
                            <p class="fw-bold text-primary mb-0">
                                {{ $service->price_label ?? 'À partir de' }} {{ number_format($service->price, 0) }} FC
                            </p>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3 d-flex gap-2">
                        <a href="{{ route('service.detail', $service->slug) }}" class="btn btn-outline-primary rounded-pill flex-fill">
                            Détails <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('reservation.create') }}?service={{ $service->id }}" class="btn btn-primary rounded-pill flex-fill">
                            <i class="fas fa-calendar-check me-1"></i>Réserver
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How it works -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title">Comment ça marche ?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-6 text-center fade-in">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:70px;height:70px;font-size:1.5rem;font-weight:bold">1</div>
                <h5 class="fw-bold">Choisir</h5>
                <p class="text-muted small">Sélectionnez le service souhaité</p>
            </div>
            <div class="col-md-3 col-6 text-center fade-in">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:70px;height:70px;font-size:1.5rem;font-weight:bold">2</div>
                <h5 class="fw-bold">Réserver</h5>
                <p class="text-muted small">Remplissez le formulaire de réservation</p>
            </div>
            <div class="col-md-3 col-6 text-center fade-in">
                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:70px;height:70px;font-size:1.5rem;font-weight:bold">3</div>
                <h5 class="fw-bold">Confirmer</h5>
                <p class="text-muted small">Nous vous contactons pour confirmer</p>
            </div>
            <div class="col-md-3 col-6 text-center fade-in">
                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:70px;height:70px;font-size:1.5rem;font-weight:bold">4</div>
                <h5 class="fw-bold">Profiter</h5>
                <p class="text-muted small">Profitez d'un espace propre et sain</p>
            </div>
        </div>
    </div>
</section>
@endsection
