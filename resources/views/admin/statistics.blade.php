@extends('admin.layouts.app')
@section('title', 'Statistiques')

@section('content')
<!-- Period Filter -->
<div class="table-card mb-4">
    <form method="GET" action="{{ route('admin.statistics') }}" class="d-flex align-items-center gap-3 flex-wrap">
        <label class="fw-bold mb-0"><i class="fas fa-filter me-1"></i> Période :</label>
        <select name="period" class="form-select" style="width:auto" onchange="this.form.submit()">
            <option value="7" {{ $period == '7' ? 'selected' : '' }}>7 derniers jours</option>
            <option value="30" {{ $period == '30' ? 'selected' : '' }}>30 derniers jours</option>
            <option value="90" {{ $period == '90' ? 'selected' : '' }}>90 derniers jours</option>
            <option value="365" {{ $period == '365' ? 'selected' : '' }}>12 derniers mois</option>
        </select>
    </form>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Visites (période)</p>
                    <h3 class="mb-0 fw-bold">{{ number_format($totalVisits) }}</h3>
                </div>
                <div class="icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-eye"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Visiteurs uniques</p>
                    <h3 class="mb-0 fw-bold text-info">{{ number_format($uniqueVisitors) }}</h3>
                </div>
                <div class="icon bg-info bg-opacity-10 text-info"><i class="fas fa-users"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Visites aujourd'hui</p>
                    <h3 class="mb-0 fw-bold text-success">{{ number_format($todayVisits) }}</h3>
                    <small class="text-muted">{{ $todayUnique }} uniques</small>
                </div>
                <div class="icon bg-success bg-opacity-10 text-success"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Activités suspectes</p>
                    <h3 class="mb-0 fw-bold {{ $suspiciousCount > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($suspiciousCount) }}</h3>
                </div>
                <div class="icon {{ $suspiciousCount > 0 ? 'bg-danger' : 'bg-success' }} bg-opacity-10 {{ $suspiciousCount > 0 ? 'text-danger' : 'text-success' }}">
                    <i class="fas fa-shield-alt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#tab-visits"><i class="fas fa-chart-bar me-1"></i> Visites</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#tab-security">
            <i class="fas fa-shield-alt me-1"></i> Sécurité
            @if($suspiciousCount > 0)
                <span class="badge bg-danger ms-1">{{ $suspiciousCount }}</span>
            @endif
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#tab-details"><i class="fas fa-list me-1"></i> Détails</a>
    </li>
</ul>

<div class="tab-content">
    <!-- TAB VISITS -->
    <div class="tab-pane fade show active" id="tab-visits">
        <!-- Daily Chart -->
        <div class="table-card mb-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-chart-area me-2 text-primary"></i>Visites par jour</h5>
            <canvas id="dailyChart" height="80"></canvas>
        </div>

        <div class="row g-4 mb-4">
            <!-- Monthly Chart -->
            <div class="col-lg-8">
                <div class="table-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-chart-bar me-2 text-success"></i>Visites par mois</h5>
                    <canvas id="monthlyChart" height="80"></canvas>
                </div>
            </div>

            <!-- Devices -->
            <div class="col-lg-4">
                <div class="table-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-mobile-alt me-2 text-info"></i>Appareils</h5>
                    <canvas id="deviceChart" height="200"></canvas>
                    <div class="mt-3">
                        @php
                            $deviceLabels = ['desktop' => 'Ordinateur', 'mobile' => 'Mobile', 'tablet' => 'Tablette'];
                            $deviceIcons = ['desktop' => 'fa-desktop', 'mobile' => 'fa-mobile-alt', 'tablet' => 'fa-tablet-alt'];
                            $deviceColors = ['desktop' => 'primary', 'mobile' => 'success', 'tablet' => 'warning'];
                        @endphp
                        @foreach($devices as $type => $count)
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <span><i class="fas {{ $deviceIcons[$type] ?? 'fa-question' }} me-2 text-{{ $deviceColors[$type] ?? 'secondary' }}"></i>{{ $deviceLabels[$type] ?? $type }}</span>
                            <span class="badge bg-{{ $deviceColors[$type] ?? 'secondary' }}">{{ number_format($count) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Hourly Distribution -->
            <div class="col-lg-6">
                <div class="table-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-clock me-2 text-warning"></i>Distribution horaire (aujourd'hui)</h5>
                    <canvas id="hourlyChart" height="120"></canvas>
                </div>
            </div>

            <!-- Top Referers -->
            <div class="col-lg-6">
                <div class="table-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-link me-2 text-info"></i>Sources de trafic</h5>
                    @if($topReferers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-sm">
                            <thead class="table-light">
                                <tr><th>Source</th><th class="text-end">Visites</th></tr>
                            </thead>
                            <tbody>
                                @foreach($topReferers as $ref)
                                <tr>
                                    <td><small class="text-break">{{ Str::limit($ref->referer, 60) }}</small></td>
                                    <td class="text-end"><span class="badge bg-info">{{ $ref->visits }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted text-center py-3">Aucune source de trafic enregistrée</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- TAB SECURITY -->
    <div class="tab-pane fade" id="tab-security">
        @if($suspiciousCount > 0)
        <!-- Alert -->
        <div class="alert alert-danger d-flex align-items-center mb-4">
            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
            <div>
                <strong>{{ number_format($suspiciousCount) }} activité(s) suspecte(s) détectée(s)</strong> durant les {{ $period }} derniers jours.
                <br><small>Des erreurs 404 fréquentes ({{ number_format($notFoundCount) }} au total) peuvent aussi indiquer des tentatives de scanning.</small>
            </div>
        </div>
        @else
        <div class="alert alert-success d-flex align-items-center mb-4">
            <i class="fas fa-check-circle fa-2x me-3"></i>
            <div>
                <strong>Aucune activité suspecte détectée</strong> durant les {{ $period }} derniers jours.
                <br><small>Erreurs 404 : {{ number_format($notFoundCount) }}</small>
            </div>
        </div>
        @endif

        <div class="row g-4 mb-4">
            <!-- Suspicious per day Chart -->
            <div class="col-lg-8">
                <div class="table-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-chart-line me-2 text-danger"></i>Activités suspectes par jour</h5>
                    <canvas id="suspiciousChart" height="80"></canvas>
                </div>
            </div>

            <!-- Attack Types -->
            <div class="col-lg-4">
                <div class="table-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-bug me-2 text-danger"></i>Types d'attaques</h5>
                    @if($attackTypes->count() > 0)
                        @foreach($attackTypes as $attack)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <small class="text-break" style="max-width:70%">{{ Str::limit($attack->suspicious_reason, 50) }}</small>
                            <span class="badge bg-danger">{{ $attack->total }}</span>
                        </div>
                        @endforeach
                    @else
                    <p class="text-muted text-center py-3">Aucune attaque détectée</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Suspicious IPs -->
        <div class="table-card mb-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-user-secret me-2 text-danger"></i>Adresses IP suspectes</h5>
            @if($suspiciousIps->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Adresse IP</th>
                            <th class="text-center">Tentatives</th>
                            <th>Dernière tentative</th>
                            <th class="text-center">Niveau</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suspiciousIps as $ip)
                        <tr>
                            <td><code>{{ $ip->ip_address }}</code></td>
                            <td class="text-center"><span class="badge bg-danger">{{ $ip->attempts }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($ip->last_attempt)->diffForHumans() }}</td>
                            <td class="text-center">
                                @if($ip->attempts > 20)
                                    <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>Critique</span>
                                @elseif($ip->attempts > 5)
                                    <span class="badge bg-warning text-dark"><i class="fas fa-exclamation me-1"></i>Modéré</span>
                                @else
                                    <span class="badge bg-info"><i class="fas fa-info-circle me-1"></i>Faible</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted text-center py-4">Aucune IP suspecte détectée</p>
            @endif
        </div>

        <!-- Recent Suspicious Activity -->
        <div class="table-card">
            <h5 class="fw-bold mb-3"><i class="fas fa-history me-2 text-warning"></i>Dernières activités suspectes</h5>
            @if($suspiciousVisits->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>IP</th>
                            <th>URL</th>
                            <th>Méthode</th>
                            <th>Raison</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suspiciousVisits as $visit)
                        <tr>
                            <td><small>{{ $visit->created_at->format('d/m/Y H:i') }}</small></td>
                            <td><code>{{ $visit->ip_address }}</code></td>
                            <td><small class="text-break" style="max-width:200px;display:inline-block">{{ Str::limit($visit->url, 40) }}</small></td>
                            <td><span class="badge bg-secondary">{{ $visit->method }}</span></td>
                            <td><small class="text-danger">{{ Str::limit($visit->suspicious_reason, 50) }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted text-center py-4">Aucune activité suspecte récente</p>
            @endif
        </div>
    </div>

    <!-- TAB DETAILS -->
    <div class="tab-pane fade" id="tab-details">
        <!-- Top Pages -->
        <div class="table-card mb-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-file me-2 text-primary"></i>Pages les plus visitées</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Page</th>
                            <th class="text-end">Visites</th>
                            <th style="width:40%">Proportion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topPages as $i => $page)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><code>/{{ $page->url }}</code></td>
                            <td class="text-end"><span class="badge bg-primary">{{ number_format($page->visits) }}</span></td>
                            <td>
                                @php $pct = $totalVisits > 0 ? round(($page->visits / $totalVisits) * 100, 1) : 0; @endphp
                                <div class="progress" style="height:20px">
                                    <div class="progress-bar bg-primary" style="width:{{ $pct }}%">{{ $pct }}%</div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daily Data Table -->
        <div class="table-card">
            <h5 class="fw-bold mb-3"><i class="fas fa-table me-2 text-success"></i>Données journalières</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th class="text-end">Total visites</th>
                            <th class="text-end">Visiteurs uniques</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($visitsPerDay->reverse() as $day)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($day->date)->format('d/m/Y') }}</td>
                            <td class="text-end">{{ number_format($day->total) }}</td>
                            <td class="text-end">{{ number_format($day->unique_visitors) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const colors = {
        primary: '#0d6efd',
        success: '#198754',
        warning: '#ffc107',
        danger: '#dc3545',
        info: '#0dcaf0',
        primaryLight: 'rgba(13,110,253,0.1)',
        successLight: 'rgba(25,135,84,0.1)',
        dangerLight: 'rgba(220,53,69,0.1)',
    };

    // Daily visits chart
    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($visitsPerDay->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))) !!},
            datasets: [
                {
                    label: 'Total visites',
                    data: {!! json_encode($visitsPerDay->pluck('total')) !!},
                    borderColor: colors.primary,
                    backgroundColor: colors.primaryLight,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Visiteurs uniques',
                    data: {!! json_encode($visitsPerDay->pluck('unique_visitors')) !!},
                    borderColor: colors.success,
                    backgroundColor: colors.successLight,
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Monthly chart
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($visitsPerMonth->pluck('month')->map(function($m) {
                $months = ['01'=>'Jan','02'=>'Fév','03'=>'Mar','04'=>'Avr','05'=>'Mai','06'=>'Juin','07'=>'Juil','08'=>'Août','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Déc'];
                $parts = explode('-', $m);
                return ($months[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
            })) !!},
            datasets: [
                {
                    label: 'Total visites',
                    data: {!! json_encode($visitsPerMonth->pluck('total')) !!},
                    backgroundColor: colors.primary
                },
                {
                    label: 'Visiteurs uniques',
                    data: {!! json_encode($visitsPerMonth->pluck('unique_visitors')) !!},
                    backgroundColor: colors.success
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Device chart
    new Chart(document.getElementById('deviceChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(collect($devices)->keys()->map(fn($k) => ['desktop'=>'Ordinateur','mobile'=>'Mobile','tablet'=>'Tablette'][$k] ?? $k)) !!},
            datasets: [{
                data: {!! json_encode(collect($devices)->values()) !!},
                backgroundColor: [colors.primary, colors.success, colors.warning]
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Hourly chart
    const hourlyData = Array.from({length: 24}, (_, i) => {
        const data = @json($hourlyVisits);
        return data[i] || 0;
    });
    new Chart(document.getElementById('hourlyChart'), {
        type: 'bar',
        data: {
            labels: Array.from({length: 24}, (_, i) => i + 'h'),
            datasets: [{
                label: 'Visites',
                data: hourlyData,
                backgroundColor: colors.warning
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Suspicious chart
    new Chart(document.getElementById('suspiciousChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($suspiciousPerDay->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))) !!},
            datasets: [{
                label: 'Activités suspectes',
                data: {!! json_encode($suspiciousPerDay->pluck('total')) !!},
                borderColor: colors.danger,
                backgroundColor: colors.dangerLight,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
</script>
@endsection
