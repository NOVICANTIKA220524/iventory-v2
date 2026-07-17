@extends('petugas.layout.app')

@section('title', 'Dashboard Petugas')

@section('konten')
<div class="container-fluid p-0">
    <div class="row mb-4" data-aos="fade-down">
        <div class="col-12">
            <div class="alert alert-warning border-0 shadow-sm text-dark d-flex align-items-center" role="alert">
                <i class="fas fa-smile-beam fa-2x me-3 text-warning"></i>
                <div>
                    <h5 class="alert-heading fw-bold mb-0">Selamat Datang, {{ Auth::guard('petugas')->user()->nama ?? 'Nama Petugas' }}!</h5>
                    <p class="mb-0 text-muted">Selamat bertugas di sistem logistik gudang. Jaga kesehatan Anda.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card-stat bg-blue h-100 d-flex flex-column justify-content-between">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $jumlahBarangMasuk ?? 0 }}</div>
                        <div class="stat-label">Barang Masuk</div>
                    </div>
                    <i class="fas fa-cart-plus fa-3x opacity-50"></i>
                </div>
                <a href="{{ route('petugas.barang-masuk.index') }}" class="text-white text-decoration-none px-3 py-2 bg-dark bg-opacity-10 d-block text-center small">
                    Lihat Detail <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card-stat bg-orange h-100 d-flex flex-column justify-content-between">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $jumlahAjuan ?? 0 }}</div>
                        <div class="stat-label">Total Ajuan</div>
                    </div>
                    <i class="fas fa-gift fa-3x opacity-50"></i>
                </div>
                <a href="{{ route('petugas.ajuan.index') }}" class="text-white text-decoration-none px-3 py-2 bg-dark bg-opacity-10 d-block text-center small">
                    Lihat Detail <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card-stat bg-green h-100 d-flex flex-column justify-content-between">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $ajuanDisetujui ?? 0 }}</div>
                        <div class="stat-label">Ajuan Disetujui</div>
                    </div>
                    <i class="fas fa-check-circle fa-3x opacity-50"></i>
                </div>
                <a href="{{ route('petugas.ajuan.index') }}" class="text-white text-decoration-none px-3 py-2 bg-dark bg-opacity-10 d-block text-center small">
                    Lihat Detail <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="card-stat bg-secondary h-100 d-flex flex-column justify-content-between" style="background-color: #6c757d !important;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value">{{ $jumlahPeminjaman ?? 0 }}</div>
                        <div class="stat-label">Aset Dipinjam</div>
                    </div>
                    <i class="fas fa-boxes-packing fa-3x opacity-50"></i>
                </div>
                <a href="{{ route('petugas.peminjaman.index') }}" class="text-white text-decoration-none px-3 py-2 bg-dark bg-opacity-10 d-block text-center small">
                    Kelola Pinjaman <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row mt-5" data-aos="fade-up" data-aos-delay="500">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-3 bg-info text-white position-relative overflow-visible">
                
                <div class="position-absolute bg-white text-dark fw-bold px-3 py-2 rounded-3 shadow-sm border small animate-bounce" 
                     style="top: -45px; left: 35px; z-index: 10; font-size: 12px;">
                    <i class="fas fa-comment-dots text-info me-1"></i> Yuk, tanya AI untuk info stok terbaru!
                    <div class="position-absolute border-start border-top bg-white" 
                         style="width: 10px; height: 10px; bottom: -6px; left: 20px; transform: rotate(225deg); border-color: transparent transparent #dee2e6 #dee2e6;"></div>
                </div>

                <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap pt-5">
                    <div class="d-flex align-items-center mb-3 mb-md-0">
                        <div class="position-relative me-4">
                            <i class="fas fa-robot fa-3x text-white"></i>
                            <span class="position-absolute top-0 start-100 translate-middle p-1.5 bg-success border border-light rounded-circle animate-pulse"></span>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Butuh Informasi Stok Cepat?</h5>
                            <p class="mb-0 text-white-50">Gunakan layanan Asisten Chatbot Virtual berbasis AI untuk memeriksa sisa logistik dan status pinjaman tanpa ribet.</p>
                        </div>
                    </div>
                    <a href="{{ route('petugas.chatbot.index') }}" class="btn btn-light fw-bold text-info rounded-pill px-4 py-2 shadow-sm transform-hover">
                        <i class="fas fa-comments me-2"></i> Buka Chatbot AI
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animasi sederhana untuk balon chat */
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }
    .animate-bounce { animation: bounce 2s infinite ease-in-out; }
    
    @keyframes pulse {
        0% { transform: scale(0.9); opacity: 0.7; }
        50% { transform: scale(1.1); opacity: 1; }
        100% { transform: scale(0.9); opacity: 0.7; }
    }
    .animate-pulse { animation: pulse 1.5s infinite ease-in-out; }
    .transform-hover:hover { transform: scale(1.05); transition: 0.2s; }
</style>
@endsection