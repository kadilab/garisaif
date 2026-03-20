@extends('admin.layouts.app')
@section('title', 'Tableau de bord')

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Réservations</p>
                    <h3 class="mb-0 fw-bold">{{ $stats['total_reservations'] }}</h3>
                </div>
                <div class="icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">En attente</p>
                    <h3 class="mb-0 fw-bold text-warning">{{ $stats['pending_reservations'] }}</h3>
                </div>
                <div class="icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-clock"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Confirmées</p>
                    <h3 class="mb-0 fw-bold text-success">{{ $stats['confirmed_reservations'] }}</h3>
                </div>
                <div class="icon bg-success bg-opacity-10 text-success"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Messages non lus</p>
                    <h3 class="mb-0 fw-bold text-danger">{{ $stats['unread_contacts'] }}</h3>
                </div>
                <div class="icon bg-danger bg-opacity-10 text-danger"><i class="fas fa-envelope"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Latest Reservations -->
    <div class="col-lg-8">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-calendar-alt me-2 text-primary"></i>Dernières réservations</h5>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestReservations as $reservation)
                        <tr>
                            <td>
                                <strong>{{ $reservation->name }}</strong><br>
                                <small class="text-muted">{{ $reservation->phone }}</small>
                            </td>
                            <td>{{ $reservation->service->name ?? 'N/A' }}</td>
                            <td>{{ $reservation->desired_date->format('d/m/Y') }}</td>
                            <td>
                                @if($reservation->status === 'en_attente')
                                    <span class="badge bg-warning badge-status">En attente</span>
                                @elseif($reservation->status === 'confirme')
                                    <span class="badge bg-primary badge-status">Confirmé</span>
                                @else
                                    <span class="badge bg-success badge-status">Terminé</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Aucune réservation</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Popular Services -->
    <div class="col-lg-4">
        <div class="table-card">
            <h5 class="fw-bold mb-3"><i class="fas fa-star me-2 text-warning"></i>Services populaires</h5>
            @forelse($popularServices as $service)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <span>{{ $service->name }}</span>
                <span class="badge bg-primary rounded-pill">{{ $service->reservations_count }}</span>
            </div>
            @empty
            <p class="text-muted text-center">Aucun service</p>
            @endforelse
        </div>

        <div class="table-card mt-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-envelope me-2 text-info"></i>Derniers messages</h5>
            @forelse($latestContacts as $contact)
            <div class="py-2 border-bottom">
                <div class="d-flex justify-content-between">
                    <strong class="small">{{ $contact->name }}</strong>
                    @if(!$contact->is_read)
                        <span class="badge bg-danger" style="font-size:0.65rem">Nouveau</span>
                    @endif
                </div>
                <small class="text-muted">{{ Str::limit($contact->message, 50) }}</small>
            </div>
            @empty
            <p class="text-muted text-center">Aucun message</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
