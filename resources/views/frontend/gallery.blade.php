@extends('frontend.layouts.app')
@section('title', 'Galerie - ' . ($settings['site_name'] ?? 'GARI SAFI'))

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Notre Galerie</h1>
        <p class="lead opacity-75">Découvrez nos réalisations en images et vidéos</p>
    </div>
</div>

<!-- Filter Tabs -->
<section class="section-padding">
    <div class="container">
        <ul class="nav nav-pills justify-content-center mb-5" id="galleryTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4" id="images-tab" data-bs-toggle="tab" data-bs-target="#images" type="button">
                    <i class="fas fa-images me-2"></i>Images ({{ $images->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4" id="videos-tab" data-bs-toggle="tab" data-bs-target="#videos" type="button">
                    <i class="fas fa-video me-2"></i>Vidéos ({{ $videos->count() }})
                </button>
            </li>
        </ul>

        <div class="tab-content" id="galleryTabContent">
            <!-- Images Tab -->
            <div class="tab-pane fade show active" id="images" role="tabpanel">
                @if($images->count() > 0)
                <div class="row g-3">
                    @foreach($images as $image)
                    <div class="col-lg-4 col-md-6 col-sm-6 fade-in">
                        <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal{{ $image->id }}">
                            <img src="{{ asset('storage/' . $image->file_path) }}" class="w-100" style="height:280px;object-fit:cover" alt="{{ $image->title }}">
                            <div class="gallery-overlay">
                                <div class="text-center">
                                    <i class="fas fa-search-plus fa-2x mb-2"></i>
                                    @if($image->title)
                                        <p class="mb-0">{{ $image->title }}</p>
                                    @endif
                                    <span class="badge mt-1" style="background-color: var(--primary);">
                                        {{ $image->category === 'before_after' ? 'Avant/Après' : ($image->category === 'transformation' ? 'Transformation' : 'Général') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Image Modal -->
                    <div class="modal fade" id="imageModal{{ $image->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title">{{ $image->title ?? 'Image' }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <img src="{{ asset('storage/' . $image->file_path) }}" class="w-100" alt="{{ $image->title }}">
                                </div>
                                @if($image->description)
                                <div class="modal-footer border-0">
                                    <p class="text-muted mb-0">{{ $image->description }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucune image disponible pour le moment.</p>
                </div>
                @endif
            </div>

            <!-- Videos Tab -->
            <div class="tab-pane fade" id="videos" role="tabpanel">
                @if($videos->count() > 0)
                <div class="row g-4">
                    @foreach($videos as $video)
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <video controls class="w-100" style="max-height:250px;background:#000" preload="metadata">
                                <source src="{{ asset('storage/' . $video->file_path) }}">
                            </video>
                            <div class="card-body">
                                <h6 class="fw-bold mb-1">{{ $video->title ?? 'Vidéo de nettoyage' }}</h6>
                                <span class="badge" style="background-color: var(--green);">
                                    {{ $video->category === 'transformation' ? 'Transformation' : ($video->category === 'before_after' ? 'Avant/Après' : 'Général') }}
                                </span>
                                @if($video->description)
                                    <p class="text-muted small mt-2 mb-0">{{ $video->description }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-video fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Aucune vidéo disponible pour le moment.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
