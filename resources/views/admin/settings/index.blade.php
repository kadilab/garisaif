@extends('admin.layouts.app')
@section('title', 'Paramètres du site')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            {{-- Identité du site --}}
            <div class="table-card mb-4">
                <h5 class="fw-bold mb-4"><i class="fas fa-globe me-2 text-primary"></i>Identité du site</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nom du site</label>
                        <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'GARI SAFI' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Logo</label>
                        @if(!empty($settings['logo']))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $settings['logo']) }}" height="40" alt="Logo">
                            </div>
                        @endif
                        <input type="file" name="logo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Logo Footer <small class="text-muted">(différent du logo principal)</small></label>
                        @if(!empty($settings['footer_logo']))
                            <div class="mb-2 p-2 rounded" style="background:#111827; display:inline-block">
                                <img src="{{ asset('storage/' . $settings['footer_logo']) }}" height="40" alt="Logo Footer">
                            </div>
                        @endif
                        <input type="file" name="footer_logo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="site_description" class="form-control" rows="3">{{ $settings['site_description'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Couleurs du thème --}}
            <div class="table-card mb-4">
                <h5 class="fw-bold mb-4"><i class="fas fa-palette me-2 text-primary"></i>Couleurs du thème</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Couleur principale</label>
                        <div class="input-group">
                            <input type="color" name="primary_color" class="form-control form-control-color" value="{{ $settings['primary_color'] ?? '#0d6efd' }}">
                            <input type="text" class="form-control" value="{{ $settings['primary_color'] ?? '#0d6efd' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Couleur secondaire (vert)</label>
                        <div class="input-group">
                            <input type="color" name="secondary_color" class="form-control form-control-color" value="{{ $settings['secondary_color'] ?? '#198754' }}">
                            <input type="text" class="form-control" value="{{ $settings['secondary_color'] ?? '#198754' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Couleur sombre</label>
                        <div class="input-group">
                            <input type="color" name="dark_color" class="form-control form-control-color" value="{{ $settings['dark_color'] ?? '#1a237e' }}">
                            <input type="text" class="form-control" value="{{ $settings['dark_color'] ?? '#1a237e' }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section Hero (page d'accueil) --}}
            <div class="table-card mb-4">
                <h5 class="fw-bold mb-4"><i class="fas fa-image me-2 text-primary"></i>Section Hero (page d'accueil)</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image d'arrière-plan Hero</label>
                        @if(!empty($settings['hero_image']))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $settings['hero_image']) }}" height="80" class="rounded" alt="Hero">
                            </div>
                        @endif
                        <input type="file" name="hero_image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Badge Hero</label>
                        <input type="text" name="hero_badge" class="form-control" value="{{ $settings['hero_badge'] ?? 'Entreprise professionnelle de nettoyage' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Titre Hero</label>
                        <input type="text" name="hero_title" class="form-control" value="{{ $settings['hero_title'] ?? "Votre espace mérite d'être impeccable" }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Sous-titre Hero</label>
                        <textarea name="hero_subtitle" class="form-control" rows="2">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Section Résultat garanti --}}
            <div class="table-card mb-4">
                <h5 class="fw-bold mb-4"><i class="fas fa-award me-2 text-primary"></i>Section "Résultat garanti"</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image</label>
                        @if(!empty($settings['guarantee_image']))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $settings['guarantee_image']) }}" height="80" class="rounded" alt="Garantie">
                            </div>
                        @endif
                        <input type="file" name="guarantee_image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Titre</label>
                        <input type="text" name="guarantee_title" class="form-control" value="{{ $settings['guarantee_title'] ?? 'Résultat garanti' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Texte</label>
                        <textarea name="guarantee_text" class="form-control" rows="2">{{ $settings['guarantee_text'] ?? 'Satisfaction complète ou nous revenons gratuitement !' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Contact & Réseaux sociaux --}}
            <div class="table-card mb-4">
                <h5 class="fw-bold mb-4"><i class="fas fa-address-book me-2 text-primary"></i>Contact & Réseaux sociaux</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? '' }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="address" class="form-control" value="{{ $settings['address'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ $settings['whatsapp'] ?? '' }}" placeholder="+243...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Facebook</label>
                        <input type="text" name="facebook" class="form-control" value="{{ $settings['facebook'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Instagram</label>
                        <input type="text" name="instagram" class="form-control" value="{{ $settings['instagram'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">TikTok</label>
                        <input type="text" name="tiktok" class="form-control" value="{{ $settings['tiktok'] ?? '' }}">
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Enregistrer les paramètres</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Sync color picker with text input
    document.querySelectorAll('input[type="color"]').forEach(picker => {
        picker.addEventListener('input', function() {
            this.nextElementSibling.value = this.value;
        });
    });
</script>
@endsection
