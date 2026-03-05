@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
/* Hero Banner with Police Car */
.hero-banner {
    background: linear-gradient(135deg, #8B1538 0%, #A91D3A 50%, #C51E42 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(139, 21, 56, 0.3);
}

.hero-content {
    position: relative;
    z-index: 2;
    color: white;
}

.hero-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.hero-subtitle {
    font-size: 1rem;
    opacity: 0.95;
    margin-bottom: 0;
}

.hero-illustration {
    position: absolute;
    right: 2rem;
    bottom: 0;
    width: 280px;
    height: 180px;
    z-index: 1;
}

/* Police Car SVG Animation */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes siren {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

.police-car {
    animation: float 3s ease-in-out infinite;
}

.siren-light {
    animation: siren 1s ease-in-out infinite;
}

/* Decorative Elements */
.hero-decoration {
    position: absolute;
    opacity: 0.1;
}

.decoration-circle {
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: white;
    position: absolute;
    top: -100px;
    right: -50px;
}

.decoration-dots {
    position: absolute;
    bottom: 20px;
    left: 20px;
}

.dot {
    width: 8px;
    height: 8px;
    background: white;
    border-radius: 50%;
    display: inline-block;
    margin: 0 4px;
    opacity: 0.3;
}

/* About System Section */
.about-system-section {
    background: white;
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
    margin-bottom: 2rem;
}

.about-system-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #8B1538 0%, #A91D3A 50%, #C51E42 100%);
}

.about-content {
    position: relative;
    z-index: 2;
}

.about-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 1.2rem;
    position: relative;
    display: inline-block;
}

.about-title::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #8B1538 0%, #A91D3A 100%);
    border-radius: 2px;
}

.about-description {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #4a4a4a;
    margin-bottom: 2rem;
    text-align: justify;
}

/* Vehicle Image Styles */
.vehicle-image-wrapper {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
    transition: all 0.3s ease;
}

.vehicle-image-wrapper:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.18);
}

.vehicle-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.vehicle-image-wrapper:hover .vehicle-image {
    transform: scale(1.05);
}

/* Motorcycle Image - Large Right */
.motorcycle-image {
    height: 450px;
}

/* Car Image - Bottom Left Smaller */
.car-image {
    height: 200px;
    margin-top: 1.5rem;
}

/* Image Badge */
.image-badge {
    position: absolute;
    bottom: 15px;
    left: 15px;
    background: rgba(139, 21, 56, 0.95);
    backdrop-filter: blur(10px);
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
}

.vehicle-image-wrapper:hover .image-badge {
    background: rgba(139, 21, 56, 1);
    transform: translateY(-3px);
}

.image-badge i {
    font-size: 1.1rem;
}

/* Stats Card */
.stats-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    position: relative;
    overflow: hidden;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.stats-card.primary {
    border-left-color: #8B1538;
}

.stats-card.info {
    border-left-color: #1e40af;
}

.stats-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.stats-card.primary .stats-icon {
    background: linear-gradient(135deg, rgba(139, 21, 56, 0.1) 0%, rgba(169, 29, 58, 0.15) 100%);
    color: #8B1538;
}

.stats-card.info .stats-icon {
    background: linear-gradient(135deg, rgba(30, 64, 175, 0.1) 0%, rgba(37, 99, 235, 0.15) 100%);
    color: #1e40af;
}

.stats-label {
    font-size: 0.8rem;
    color: #666;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.stats-value {
    font-size: 2.2rem;
    font-weight: 700;
    color: #1a1a1a;
    line-height: 1;
    margin-bottom: 0.4rem;
}

.stats-description {
    font-size: 0.8rem;
    color: #999;
    margin-top: 0.4rem;
}

/* Chart Section */
.chart-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    height: 100%;
}

.chart-header {
    border-bottom: 2px solid #f1f1f1;
    padding-bottom: 0.8rem;
    margin-bottom: 1.5rem;
}

.chart-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1a1a1a;
    display: flex;
    align-items: center;
    gap: 8px;
}

.chart-title i {
    color: #8B1538;
    font-size: 1.2rem;
}

/* Progress Bar Custom */
.condition-item {
    margin-bottom: 1.5rem;
}

.condition-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.condition-label {
    font-weight: 600;
    font-size: 0.9rem;
}

.condition-label.success {
    color: #2d5016;
}

.condition-label.warning {
    color: #cc8800;
}

.condition-label.danger {
    color: #991b1b;
}

.condition-value {
    background: #f1f1f1;
    padding: 4px 10px;
    border-radius: 5px;
    font-weight: 600;
    font-size: 0.8rem;
}

.condition-description {
    color: #666;
    font-size: 0.8rem;
    margin-bottom: 0.5rem;
}

.progress-custom {
    height: 10px;
    border-radius: 5px;
    background: #f1f1f1;
    overflow: hidden;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.08);
}

.progress-bar-custom {
    height: 100%;
    border-radius: 5px;
    transition: width 1s ease;
}

.progress-bar-custom.success {
    background: linear-gradient(90deg, #2d5016 0%, #3d6b1f 100%);
    box-shadow: 0 1px 3px rgba(45, 80, 22, 0.3);
}

.progress-bar-custom.warning {
    background: linear-gradient(90deg, #cc8800 0%, #ea9c00 100%);
    box-shadow: 0 1px 3px rgba(204, 136, 0, 0.3);
}

.progress-bar-custom.danger {
    background: linear-gradient(90deg, #991b1b 0%, #b91c1c 100%);
    box-shadow: 0 1px 3px rgba(153, 27, 27, 0.3);
}

/* Recent Vehicles Table */
.table-formal {
    margin-top: 0.8rem;
    font-size: 0.85rem;
}

.table-formal thead th {
    background: linear-gradient(135deg, #8B1538 0%, #A91D3A 100%);
    color: white;
    font-weight: 600;
    padding: 0.8rem;
    border: none;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.table-formal tbody td {
    padding: 0.8rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f1f1;
    font-size: 0.85rem;
}

.table-formal tbody tr:hover {
    background: rgba(139, 21, 56, 0.03);
    transition: background 0.2s ease;
}

.table-formal tbody tr:last-child td {
    border-bottom: none;
}

.badge-formal {
    padding: 4px 10px;
    border-radius: 5px;
    font-weight: 600;
    font-size: 0.7rem;
    display: inline-block;
}

.badge-formal.success {
    background: rgba(45, 80, 22, 0.1);
    color: #2d5016;
    border: 1px solid rgba(45, 80, 22, 0.2);
}

.badge-formal.warning {
    background: rgba(204, 136, 0, 0.1);
    color: #cc8800;
    border: 1px solid rgba(204, 136, 0, 0.2);
}

.badge-formal.danger {
    background: rgba(153, 27, 27, 0.1);
    color: #991b1b;
    border: 1px solid rgba(153, 27, 27, 0.2);
}

/* Responsive adjustments */
@media (max-width: 991px) {
    .about-system-section {
        padding: 2rem;
    }
    
    .about-title {
        font-size: 1.6rem;
    }
    
    .about-description {
        font-size: 1rem;
    }
    
    .motorcycle-image {
        height: 350px;
    }
    
    .car-image {
        height: 250px;
        margin-top: 1rem;
    }
}

@media (max-width: 768px) {
    .hero-banner {
        padding: 1.5rem;
    }
    
    .hero-title {
        font-size: 1.4rem;
    }
    
    .hero-subtitle {
        font-size: 0.9rem;
    }
    
    .hero-illustration {
        width: 200px;
        height: 140px;
        right: 1rem;
    }
    
    .about-system-section {
        padding: 1.5rem;
    }
    
    .about-title {
        font-size: 1.4rem;
    }
    
    .about-description {
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }
    
    .motorcycle-image {
        height: 300px;
        margin-bottom: 1rem;
    }
    
    .car-image {
        height: 220px;
        margin-top: 0;
    }
    
    .image-badge {
        padding: 6px 12px;
        font-size: 0.75rem;
    }
    
    .stats-value {
        font-size: 1.8rem;
    }
    
    .stats-card {
        padding: 1.2rem;
    }
    
    .chart-card {
        padding: 1.2rem;
    }
}

@media (max-width: 576px) {
    .hero-illustration {
        display: none;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <!-- Hero Banner with Police Car -->
    <div class="hero-banner">
        <div class="hero-decoration">
            <div class="decoration-circle"></div>
        </div>
        
        <div class="row align-items-center">
            <div class="col-md-7">
                <div class="hero-content">
                    <h1 class="hero-title">Sistem Manajemen Kendaraan Polres</h1>
                    <p class="hero-subtitle">Monitoring dan pengelolaan aset kendaraan secara realtime</p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="hero-illustration">
                    <svg viewBox="0 0 280 180" fill="none" xmlns="http://www.w3.org/2000/svg" class="police-car">
                        <!-- Road -->
                        <rect x="0" y="140" width="280" height="40" fill="rgba(255,255,255,0.1)" rx="4"/>
                        <rect x="10" y="150" width="40" height="4" fill="rgba(255,255,255,0.3)" rx="2"/>
                        <rect x="70" y="150" width="40" height="4" fill="rgba(255,255,255,0.3)" rx="2"/>
                        <rect x="130" y="150" width="40" height="4" fill="rgba(255,255,255,0.3)" rx="2"/>
                        <rect x="190" y="150" width="40" height="4" fill="rgba(255,255,255,0.3)" rx="2"/>
                        <rect x="250" y="150" width="30" height="4" fill="rgba(255,255,255,0.3)" rx="2"/>
                        
                        <!-- Car Body -->
                        <g class="car-body">
                            <!-- Main Body -->
                            <rect x="80" y="100" width="120" height="40" fill="white" rx="8"/>
                            
                            <!-- Roof -->
                            <rect x="100" y="70" width="80" height="30" fill="white" rx="6"/>
                            
                            <!-- Windows -->
                            <rect x="105" y="75" width="30" height="20" fill="#1e40af" rx="3" opacity="0.6"/>
                            <rect x="145" y="75" width="30" height="20" fill="#1e40af" rx="3" opacity="0.6"/>
                            
                            <!-- Front -->
                            <path d="M 200 110 L 210 115 L 210 125 L 200 130 Z" fill="#e0e0e0"/>
                            
                            <!-- Back -->
                            <path d="M 80 110 L 70 115 L 70 125 L 80 130 Z" fill="#e0e0e0"/>
                            
                            <!-- Police Stripe -->
                            <rect x="90" y="115" width="100" height="8" fill="#1e40af" rx="2"/>
                            
                            <!-- Door Line -->
                            <line x1="140" y1="100" x2="140" y2="140" stroke="#ddd" stroke-width="2"/>
                            
                            <!-- Wheels -->
                            <circle cx="100" cy="140" r="12" fill="#2a2a2a"/>
                            <circle cx="100" cy="140" r="7" fill="#4a4a4a"/>
                            <circle cx="180" cy="140" r="12" fill="#2a2a2a"/>
                            <circle cx="180" cy="140" r="7" fill="#4a4a4a"/>
                            
                            <!-- Headlight -->
                            <circle cx="205" cy="118" r="4" fill="#ffd700" opacity="0.8"/>
                            
                            <!-- Taillight -->
                            <circle cx="75" cy="118" r="4" fill="#ff3333" opacity="0.8"/>
                            
                            <!-- Siren Lights -->
                            <ellipse cx="130" cy="65" rx="6" ry="4" fill="#ff3333" class="siren-light"/>
                            <ellipse cx="150" cy="65" rx="6" ry="4" fill="#1e40af" class="siren-light"/>
                            
                            <!-- Police Text -->
                            <text x="140" y="125" font-family="Arial, sans-serif" font-size="8" font-weight="bold" fill="white" text-anchor="middle">POLICE</text>
                        </g>
                        
                        <!-- Smoke/Speed Effect -->
                        <ellipse cx="60" cy="135" rx="20" ry="8" fill="rgba(255,255,255,0.2)"/>
                        <ellipse cx="50" cy="138" rx="15" ry="6" fill="rgba(255,255,255,0.1)"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="decoration-dots">
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </div>

    <!-- About System Section - TAMBAHAN BARU -->
    <div class="about-system-section">
        <div class="row align-items-center g-4">
            <!-- Left Column: Text Content -->
            <div class="col-lg-6">
                <div class="about-content">
                    <h2 class="about-title">Tentang Sistem</h2>
                    <p class="about-description">
                        Sistem ini bertujuan untuk memantau dan mengelola aset kendaraan kepolisian Polres dan polsek, 
                        termasuk mobil patroli dan sepeda motor, untuk memastikan kendaraan beroperasi 
                        dengan efisien dan optimal.
                    </p>
                    
                    <!-- Police Car Image - Bottom Left -->
                    <div class="vehicle-image-wrapper car-image">
                        <img src="{{ asset('images/mobil.jpeg') }}" alt="Mobil Patroli Polisi" class="vehicle-image">
                        <div class="image-badge">
                            <i class="bi bi-car-front-fill"></i>
                            <span>Mobil Patroli</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Motorcycle Image -->
            <div class="col-lg-6">
                <div class="vehicle-image-wrapper motorcycle-image">
                    <img src="{{ asset('images/motor.jpeg') }}" alt="Motor Patroli Polisi" class="vehicle-image">
                    <div class="image-badge">
                        <i class="bi bi-bicycle"></i>
                        <span>Motor Patroli</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards - Hanya 2 Kotak -->
    <div class="row g-3 mb-3">
        <!-- Total Kendaraan -->
        <div class="col-xl-6 col-lg-6 col-md-6">
            <div class="stats-card primary">
                <div class="stats-icon">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <div class="stats-label">Total Kendaraan</div>
                <div class="stats-value">{{ $total }}</div>
                <div class="stats-description">Unit terdaftar dalam sistem</div>
            </div>
        </div>
        
        <!-- Total Pengguna -->
        <div class="col-xl-6 col-lg-6 col-md-6">
            <div class="stats-card info">
                <div class="stats-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stats-label">Total Pengguna</div>
                <div class="stats-value">{{ $totalPengguna }}</div>
                <div class="stats-description">Pengguna aktif terdaftar</div>
            </div>
        </div>
    </div>
    
    <!-- Content Section -->
    <div class="row g-3">
        <!-- Distribusi Kondisi Kendaraan -->
        <div class="col-xl-6 col-lg-6">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="bi bi-bar-chart-fill"></i>
                        Distribusi Kondisi Kendaraan
                    </div>
                </div>
                
                <!-- Kondisi Baik -->
                <div class="condition-item">
                    <div class="condition-header">
                        <span class="condition-label success">Baik (BB)</span>
                        <span class="condition-value">{{ $kondisiBaik }} unit ({{ $total > 0 ? round(($kondisiBaik/$total)*100) : 0 }}%)</span>
                    </div>
                    <div class="condition-description">Kendaraan dalam kondisi prima dan siap operasional</div>
                    <div class="progress-custom">
                        <div class="progress-bar-custom success" style="width: {{ $total > 0 ? ($kondisiBaik/$total)*100 : 0 }}%"></div>
                    </div>
                </div>
                
                <!-- Rusak Ringan -->
                <div class="condition-item">
                    <div class="condition-header">
                        <span class="condition-label warning">Rusak Ringan (RR)</span>
                        <span class="condition-value">{{ $rusakRingan }} unit ({{ $total > 0 ? round(($rusakRingan/$total)*100) : 0 }}%)</span>
                    </div>
                    <div class="condition-description">Perlu perbaikan minor dan maintenance ringan</div>
                    <div class="progress-custom">
                        <div class="progress-bar-custom warning" style="width: {{ $total > 0 ? ($rusakRingan/$total)*100 : 0 }}%"></div>
                    </div>
                </div>
                
                <!-- Rusak Berat -->
                <div class="condition-item">
                    <div class="condition-header">
                        <span class="condition-label danger">Rusak Berat (RB)</span>
                        <span class="condition-value">{{ $rusakBerat }} unit ({{ $total > 0 ? round(($rusakBerat/$total)*100) : 0 }}%)</span>
                    </div>
                    <div class="condition-description">Memerlukan perbaikan besar dan tidak operasional</div>
                    <div class="progress-custom">
                        <div class="progress-bar-custom danger" style="width: {{ $total > 0 ? ($rusakBerat/$total)*100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Data Terbaru -->
        <div class="col-xl-6 col-lg-6">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="bi bi-clock-history"></i>
                        Data Kendaraan Terbaru
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-formal mb-0">
                        <thead>
                            <tr>
                                <th>Merek & Type</th>
                                <th>No Polisi</th>
                                <th>Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestVehicles as $vehicle)
                            <tr>
                                <td><strong>{{ $vehicle->merek }}</strong> {{ $vehicle->type }}</td>
                                <td>{{ $vehicle->no_polisi }}</td>
                                <td>
                                    @if($vehicle->kondisi == 'BB')
                                        <span class="badge-formal success">Baik</span>
                                    @elseif($vehicle->kondisi == 'RR')
                                        <span class="badge-formal warning">Rusak Ringan</span>
                                    @else
                                        <span class="badge-formal danger">Rusak Berat</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 1.5rem; opacity: 0.3;"></i>
                                    <div class="mt-2" style="font-size: 0.85rem;">Belum ada data kendaraan</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection