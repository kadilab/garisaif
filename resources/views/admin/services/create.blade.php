@extends('admin.layouts.app')
@section('title', 'Nouveau service')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <h5 class="fw-bold mb-4"><i class="fas fa-plus-circle me-2 text-primary"></i>Créer un service</h5>
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nom du service *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Icône (classe FA)</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon') }}" placeholder="fas fa-car">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description courte</label>
                        <input type="text" name="short_description" class="form-control" value="{{ old('short_description') }}" maxlength="500">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description complète *</label>
                        <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Prix</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Label prix</label>
                        <input type="text" name="price_label" class="form-control" value="{{ old('price_label') }}" placeholder="À partir de...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Ordre d'affichage</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
                            <label class="form-check-label" for="is_active">Service actif</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Enregistrer</button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary ms-2">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
