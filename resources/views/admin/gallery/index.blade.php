@extends('admin.layouts.app')
@section('title', 'Galerie')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Galerie</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMediaModal">
        <i class="fas fa-plus me-2"></i>Ajouter un média
    </button>
</div>

<!-- Images Section -->
<div class="table-card mb-4">
    <h5 class="fw-bold mb-3"><i class="fas fa-images me-2 text-primary"></i>Images ({{ $images->count() }})</h5>
    <div class="row g-3">
        @forelse($images as $image)
        <div class="col-md-3 col-sm-4 col-6">
            <div class="position-relative rounded overflow-hidden" style="height:180px">
                <img src="{{ asset('storage/' . $image->file_path) }}" class="w-100 h-100" style="object-fit:cover" alt="">
                <div class="position-absolute bottom-0 start-0 end-0 p-2 bg-dark bg-opacity-50 text-white">
                    <small>{{ $image->title ?? $image->category }}</small>
                    <form action="{{ route('admin.gallery.destroy', $image) }}" method="POST" class="d-inline float-end" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger py-0 px-1"><i class="fas fa-trash" style="font-size:0.7rem"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12"><p class="text-muted text-center">Aucune image</p></div>
        @endforelse
    </div>
</div>

<!-- Videos Section -->
<div class="table-card">
    <h5 class="fw-bold mb-3"><i class="fas fa-video me-2 text-success"></i>Vidéos ({{ $videos->count() }})</h5>
    <div class="row g-3">
        @forelse($videos as $video)
        <div class="col-md-4 col-sm-6">
            <div class="rounded overflow-hidden bg-dark">
                <video controls class="w-100" style="max-height:220px">
                    <source src="{{ asset('storage/' . $video->file_path) }}">
                </video>
                <div class="p-2 bg-light d-flex justify-content-between align-items-center">
                    <small>{{ $video->title ?? $video->category }}</small>
                    <form action="{{ route('admin.gallery.destroy', $video) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger py-0"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12"><p class="text-muted text-center">Aucune vidéo</p></div>
        @endforelse
    </div>
</div>

<!-- Add Media Modal -->
<div class="modal fade" id="addMediaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Ajouter un média</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Titre</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Type *</label>
                            <select name="type" class="form-select" required>
                                <option value="image">Image</option>
                                <option value="video">Vidéo</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Catégorie *</label>
                            <select name="category" class="form-select" required>
                                <option value="general">Général</option>
                                <option value="before_after">Avant / Après</option>
                                <option value="transformation">Transformation</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Fichier *</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-2"></i>Uploader</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
