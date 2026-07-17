@extends('admin.layout.app')

@section('title', 'Dashboard Admin - Inventory Logistik')

@section('konten')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-white p-4 rounded-3 shadow-sm">
                <h2 class="fw-bold text-dark mb-1">Selamat Datang, Admin!</h2>
                <p class="text-muted mb-0">Gunakan pintasan di bawah untuk mengelola data master gudang atau melihat riwayat mutasi logistik.</p>
            </div>
        </div>
    </div>
    @if(isset($totalNotification) && $totalNotification > 0)
    <div class="row mb-4" data-aos="fade-down">
        <div class="col-12">
            <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center justify-content-between p-4 bg-white rounded-3 position-relative overflow-hidden" role="alert" style="border-left: 5px solid #dc3545 !important;">
                
                <div class="d-flex align-items-center">
                    <div class="bg-danger text-white rounded-circle p-3 d-flex align-items-center justify-content-center me-3 animate-pulse" style="width: 55px; height: 55px;">
                        <i class="fas fa-bell fa-lg fa-bell-animation"></i>
                    </div>
                    <div>
                        <h5 class="alert-heading fw-bold text-danger mb-1">Pemberitahuan Masuk!</h5>
                        <p class="mb-0 text-muted fw-medium">Ada <span class="badge bg-danger fs-6 px-2 py-1 rounded-pill">{{ $totalNotification }}</span> ajuan pengadaan barang baru dari petugas yang belum di-ACC.</p>
                    </div>
                </div>

                <div class="mt-3 mt-md-0">
                    <a href="{{ route('admin.validasi.index') }}" class="btn btn-danger fw-bold rounded-pill px-4 py-2 shadow-sm transform-hover">
                        <i class="fas fa-arrow-right me-2"></i> Periksa & ACC Sekarang
                    </a>
                </div>

            </div>
        </div>
    </div>
@endif

    <h5 class="fw-bold text-secondary mb-3"><i class="fas fa-th-large me-2"></i>Pintasan Navigasi</h5>
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.petugas.index') }}" class="card h-100 border-0 shadow-sm text-center p-3 btn-shortcut">
                <div class="text-primary fs-3 mb-2"><i class="fas fa-user-shield"></i></div>
                <div class="fw-bold small text-dark">Data Petugas</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.supplier.index') }}" class="card h-100 border-0 shadow-sm text-center p-3 btn-shortcut">
                <div class="text-success fs-3 mb-2"><i class="fas fa-truck"></i></div>
                <div class="fw-bold small text-dark">Data Supplier</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.rak.index') }}" class="card h-100 border-0 shadow-sm text-center p-3 btn-shortcut">
                <div class="text-info fs-3 mb-2"><i class="fas fa-layer-group"></i></div>
                <div class="fw-bold small text-dark">Data Rak</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.barang.index') }}" class="card h-100 border-0 shadow-sm text-center p-3 btn-shortcut">
                <div class="text-warning fs-3 mb-2"><i class="fas fa-boxes"></i></div>
                <div class="fw-bold small text-dark">Data Barang</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.barang-masuk.index') }}" class="card h-100 border-0 shadow-sm text-center p-3 btn-shortcut">
                <div class="text-secondary fs-3 mb-2"><i class="fas fa-arrow-alt-circle-down"></i></div>
                <div class="fw-bold small text-dark">Barang Masuk</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin.barang_keluar.index') }}" class="card h-100 border-0 shadow-sm text-center p-3 btn-shortcut">
                <div class="text-danger fs-3 mb-2"><i class="fas fa-arrow-alt-circle-up"></i></div>
                <div class="fw-bold small text-dark">Barang Keluar</div>
            </a>
        </div>
    </div>

    <h5 class="fw-bold text-secondary mb-3"><i class="fas fa-chart-pie me-2"></i>Statistik Sistem</h5>
    <div class="row g-3">
        <div class="col-sm-6 col-md-4 col-lg-custom">
            <div class="card-stat bg-primary p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1 small fw-bold" style="font-size: 11px;">Total Petugas</h6>
                        <h3 class="fw-bold mb-0">{{ $jumlahPetugas }}</h3>
                    </div>
                    <i class="fas fa-users fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-custom">
            <div class="card-stat bg-success p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1 small fw-bold" style="font-size: 11px;">Total Supplier</h6>
                        <h3 class="fw-bold mb-0">{{ $jumlahSupplier }}</h3>
                    </div>
                    <i class="fas fa-truck fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-custom">
            <div class="card-stat bg-warning p-3 h-100 text-dark">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1 small fw-bold" style="font-size: 11px;">Total Rak</h6>
                        <h3 class="fw-bold mb-0">{{ $jumlahRak }}</h3>
                    </div>
                    <i class="fas fa-layer-group fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-6 col-lg-custom">
            <div class="card-stat bg-info p-3 h-100 text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1 small fw-bold" style="font-size: 11px;">Barang Masuk</h6>
                        <h3 class="fw-bold mb-0">{{ $jumlahBarangMasuk }}</h3>
                    </div>
                    <i class="fas fa-sign-in-alt fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-custom">
            <div class="card-stat bg-danger p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1 small fw-bold" style="font-size: 11px;">Barang Keluar</h6>
                        <h3 class="fw-bold mb-0">{{ $jumlahBarangKeluar }}</h3>
                    </div>
                    <i class="fas fa-sign-out-alt fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection