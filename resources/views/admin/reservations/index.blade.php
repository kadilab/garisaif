@extends('admin.layouts.app')
@section('title', 'Réservations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Réservations</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">Toutes</a>
        <a href="{{ route('admin.reservations.index', ['status' => 'en_attente']) }}" class="btn btn-sm {{ request('status') === 'en_attente' ? 'btn-warning' : 'btn-outline-warning' }}">En attente</a>
        <a href="{{ route('admin.reservations.index', ['status' => 'confirme']) }}" class="btn btn-sm {{ request('status') === 'confirme' ? 'btn-info' : 'btn-outline-info' }}">Confirmées</a>
        <a href="{{ route('admin.reservations.index', ['status' => 'termine']) }}" class="btn btn-sm {{ request('status') === 'termine' ? 'btn-success' : 'btn-outline-success' }}">Terminées</a>
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Date souhaitée</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->id }}</td>
                    <td>
                        <strong>{{ $reservation->name }}</strong><br>
                        <small class="text-muted"><i class="fas fa-phone me-1"></i>{{ $reservation->phone }}</small>
                    </td>
                    <td>{{ $reservation->service->name ?? 'N/A' }}</td>
                    <td>{{ $reservation->desired_date->format('d/m/Y') }}</td>
                    <td>
                        <form action="{{ route('admin.reservations.status', $reservation) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm" style="width:130px" onchange="this.form.submit()">
                                <option value="en_attente" {{ $reservation->status === 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="confirme" {{ $reservation->status === 'confirme' ? 'selected' : '' }}>Confirmé</option>
                                <option value="termine" {{ $reservation->status === 'termine' ? 'selected' : '' }}>Terminé</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune réservation</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $reservations->appends(request()->query())->links() }}</div>
</div>
@endsection
