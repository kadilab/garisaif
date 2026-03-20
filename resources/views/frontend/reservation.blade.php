@extends('frontend.layouts.app')
@section('title', 'Réservation - ' . ($settings['site_name'] ?? 'GARI SAFI'))

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Réserver un service</h1>
        <p class="lead opacity-75">Remplissez le formulaire ci-dessous pour demander un service</p>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4"><i class="fas fa-calendar-check text-primary me-2"></i>Formulaire de réservation</h4>

                        <form action="{{ route('reservation.store') }}" method="POST">
                            @csrf
                            <!-- Honeypot anti-spam -->
                            <div style="display:none">
                                <input type="text" name="honeypot" value="">
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nom complet *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    </div>
                                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Téléphone *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                                    </div>
                                    @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                                    </div>
                                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Service souhaité *</label>
                                    <select name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                                        <option value="">-- Choisir un service --</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" {{ (old('service_id') == $service->id || request('service') == $service->id) ? 'selected' : '' }}>
                                                {{ $service->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('service_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Adresse *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" required>
                                    </div>
                                    @error('address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Date souhaitée *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        <input type="date" name="desired_date" class="form-control @error('desired_date') is-invalid @enderror" value="{{ old('desired_date') }}" min="{{ date('Y-m-d') }}" required>
                                    </div>
                                    @error('desired_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Message (optionnel)</label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" placeholder="Décrivez vos besoins...">{{ old('message') }}</textarea>
                                    @error('message')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5">
                                    <i class="fas fa-paper-plane me-2"></i>Envoyer la demande
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Cards -->
                <div class="row g-3 mt-4">
                    <div class="col-md-4 fade-in">
                        <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                            <i class="fas fa-truck fa-2x text-primary mb-2"></i>
                            <h6 class="fw-bold">Déplacement</h6>
                            <small class="text-muted">Nous venons chez vous</small>
                        </div>
                    </div>
                    <div class="col-md-4 fade-in">
                        <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                            <i class="fas fa-store fa-2x text-success mb-2"></i>
                            <h6 class="fw-bold">Sur place</h6>
                            <small class="text-muted">Venez dans nos locaux</small>
                        </div>
                    </div>
                    <div class="col-md-4 fade-in">
                        <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                            <i class="fas fa-shield-alt fa-2x text-warning mb-2"></i>
                            <h6 class="fw-bold">Garanti</h6>
                            <small class="text-muted">Satisfaction assurée</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
