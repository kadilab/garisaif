@extends('admin.layouts.app')
@section('title', 'Détail message')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-envelope-open me-2 text-primary"></i>Message #{{ $contact->id }}</h5>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Retour
                </a>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6"><p><strong>Nom :</strong> {{ $contact->name }}</p></div>
                <div class="col-md-6"><p><strong>Email :</strong> {{ $contact->email }}</p></div>
                <div class="col-md-6"><p><strong>Téléphone :</strong> {{ $contact->phone ?? 'Non renseigné' }}</p></div>
                <div class="col-md-6"><p><strong>Sujet :</strong> {{ $contact->subject ?? 'Aucun' }}</p></div>
                <div class="col-md-6"><p><strong>Date :</strong> {{ $contact->created_at->format('d/m/Y à H:i') }}</p></div>
            </div>
            <div class="p-3 bg-light rounded">
                <h6 class="fw-bold text-muted mb-2">Message</h6>
                <p class="mb-0">{{ $contact->message }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
