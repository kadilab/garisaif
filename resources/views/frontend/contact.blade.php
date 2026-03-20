@extends('frontend.layouts.app')
@section('title', 'Contact - ' . ($settings['site_name'] ?? 'GARI SAFI'))

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Contactez-nous</h1>
        <p class="lead opacity-75">Nous sommes là pour répondre à toutes vos questions</p>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-4">
                <div class="fade-in">
                    <h4 class="fw-bold mb-4">Nos coordonnées</h4>
                    @if(!empty($settings['phone']))
                    <div class="d-flex mb-4">
                        <div class="service-icon me-3 flex-shrink-0" style="background: color-mix(in srgb, var(--primary) 10%, white); color: var(--primary);">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Téléphone</h6>
                            <p class="text-muted mb-0">{{ $settings['phone'] }}</p>
                        </div>
                    </div>
                    @endif

                    @if(!empty($settings['email']))
                    <div class="d-flex mb-4">
                        <div class="service-icon me-3 flex-shrink-0" style="background: color-mix(in srgb, var(--green) 10%, white); color: var(--green);">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email</h6>
                            <p class="text-muted mb-0">{{ $settings['email'] }}</p>
                        </div>
                    </div>
                    @endif

                    @if(!empty($settings['address']))
                    <div class="d-flex mb-4">
                        <div class="service-icon me-3 flex-shrink-0" style="background: rgba(255,193,7,0.1); color: #ffc107;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Localisation</h6>
                            <p class="text-muted mb-0">{{ $settings['address'] }}</p>
                        </div>
                    </div>
                    @endif

                    @if(!empty($settings['whatsapp']))
                    <div class="d-flex mb-4">
                        <div class="service-icon me-3 flex-shrink-0" style="background: color-mix(in srgb, var(--green) 10%, white); color: var(--green);">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">WhatsApp</h6>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp']) }}" target="_blank" rel="noopener" class="text-success text-decoration-none">
                                {{ $settings['whatsapp'] }}
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Social Media -->
                    <h6 class="fw-bold mt-4 mb-3">Suivez-nous</h6>
                    <div class="d-flex gap-3">
                        @if(!empty($settings['facebook']))
                            <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener" class="btn btn-outline-primary rounded-circle" style="width:45px;height:45px;display:flex;align-items:center;justify-content:center">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        @if(!empty($settings['instagram']))
                            <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener" class="btn btn-outline-danger rounded-circle" style="width:45px;height:45px;display:flex;align-items:center;justify-content:center">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                        @if(!empty($settings['tiktok']))
                            <a href="{{ $settings['tiktok'] }}" target="_blank" rel="noopener" class="btn btn-outline-dark rounded-circle" style="width:45px;height:45px;display:flex;align-items:center;justify-content:center">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        @endif
                        @if(!empty($settings['whatsapp']))
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp']) }}" target="_blank" rel="noopener" class="btn btn-outline-success rounded-circle" style="width:45px;height:45px;display:flex;align-items:center;justify-content:center">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4 fade-in">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4"><i class="fas fa-paper-plane text-primary me-2"></i>Envoyez-nous un message</h4>

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div style="display:none">
                                <input type="text" name="honeypot" value="">
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nom complet *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email *</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Téléphone</label>
                                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                                    @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Sujet</label>
                                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}">
                                    @error('subject')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Message *</label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5" required>{{ old('message') }}</textarea>
                                    @error('message')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5">
                                    <i class="fas fa-paper-plane me-2"></i>Envoyer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
