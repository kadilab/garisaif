@extends('admin.layouts.app')
@section('title', 'Détail réservation')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-calendar-check me-2 text-primary"></i>Réservation #{{ $reservation->id }}</h5>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Retour
                </a>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="fw-bold text-muted mb-3">Informations client</h6>
                    <p><i class="fas fa-user me-2 text-primary"></i><strong>{{ $reservation->name }}</strong></p>
                    <p><i class="fas fa-phone me-2 text-primary"></i>{{ $reservation->phone }}</p>
                    <p><i class="fas fa-envelope me-2 text-primary"></i>{{ $reservation->email ?? 'Non renseigné' }}</p>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i>{{ $reservation->address }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-muted mb-3">Détails de la demande</h6>
                    <p><i class="fas fa-concierge-bell me-2 text-success"></i><strong>{{ $reservation->service->name ?? 'N/A' }}</strong></p>
                    <p><i class="fas fa-calendar me-2 text-success"></i>{{ $reservation->desired_date->format('d/m/Y') }}</p>
                    <p><i class="fas fa-clock me-2 text-success"></i>Demandé le {{ $reservation->created_at->format('d/m/Y à H:i') }}</p>

                    <form action="{{ route('admin.reservations.status', $reservation) }}" method="POST" class="mt-3">
                        @csrf @method('PATCH')
                        <label class="form-label fw-semibold">Statut</label>
                        <div class="d-flex gap-2">
                            <select name="status" class="form-select" style="width:160px">
                                <option value="en_attente" {{ $reservation->status === 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="confirme" {{ $reservation->status === 'confirme' ? 'selected' : '' }}>Confirmé</option>
                                <option value="termine" {{ $reservation->status === 'termine' ? 'selected' : '' }}>Terminé</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>

            @if($reservation->message)
            <div class="mt-4 p-3 bg-light rounded">
                <h6 class="fw-bold text-muted mb-2">Message du client</h6>
                <p class="mb-0">{{ $reservation->message }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
