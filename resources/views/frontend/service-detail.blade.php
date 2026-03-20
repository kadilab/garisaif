@extends('frontend.layouts.app')
@section('title', $service->name . ' - ' . ($settings['site_name'] ?? 'GARI SAFI'))

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">{{ $service->name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('services') }}" class="text-white-50">Services</a></li>
                <li class="breadcrumb-item active text-white">{{ $service->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8 fade-in">
                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" class="w-100 rounded-4 mb-4" style="max-height:400px;object-fit:cover" alt="{{ $service->name }}">
                @endif

                <div class="d-flex align-items-center mb-4">
                    <div class="service-icon me-3" style="width:70px;height:70px;font-size:1.8rem; background: color-mix(in srgb, var(--primary) 10%, white); color: var(--primary);">
                        <i class="{{ $service->icon ?? 'fas fa-broom' }}"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1">{{ $service->name }}</h2>
                        @if($service->price)
                            <span class="badge bg-success fs-6">{{ $service->price_label ?? 'À partir de' }} {{ number_format($service->price, 0) }} FC</span>
                        @endif
                    </div>
                </div>

                <div class="bg-light rounded-4 p-4 mb-4">
                    {!! nl2br(e($service->description)) !!}
                </div>

                <a href="{{ route('reservation.create') }}?service={{ $service->id }}" class="btn btn-primary btn-lg rounded-pill px-5">
                    <i class="fas fa-calendar-check me-2"></i>Réserver ce service
                </a>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4 fade-in">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-info-circle text-primary me-2"></i>Informations</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i> Service professionnel
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i> Déplacement à domicile
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i> Produits de qualité
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i> Satisfaction garantie
                            </li>
                        </ul>
                    </div>
                </div>

                @if($otherServices->count() > 0)
                <div class="card border-0 shadow-sm rounded-4 fade-in">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-concierge-bell text-primary me-2"></i>Autres services</h5>
                        @foreach($otherServices as $other)
                        <a href="{{ route('service.detail', $other->slug) }}" class="d-flex align-items-center py-2 border-bottom text-decoration-none text-dark">
                            <i class="{{ $other->icon ?? 'fas fa-broom' }} text-primary me-3"></i>
                            <span>{{ $other->name }}</span>
                            <i class="fas fa-chevron-right ms-auto text-muted small"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
