<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin System')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; overflow-x: hidden; }
        
        /* SIDEBAR DEFAULT (DESKTOP/LAPTOP) */
        .sidebar-wrapper { 
            width: 260px; 
            height: 100vh; 
            background: #1a252f; 
            position: fixed; 
            top: 0; 
            left: 0; 
            z-index: 1040; 
            transition: all 0.3s ease;
            overflow-y: auto; 
        }

        /* Tampilan scrollbar di dalam sidebar */
        .sidebar-wrapper::-webkit-scrollbar { width: 6px; }
        .sidebar-wrapper::-webkit-scrollbar-track { background: #111a22; }
        .sidebar-wrapper::-webkit-scrollbar-thumb { background: #2c3e50; border-radius: 10px; }
        .sidebar-wrapper::-webkit-scrollbar-thumb:hover { background: #3498db; }
        
        .sidebar-brand {
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            background: #111a22;
            border-bottom: 1px solid #2c3e50;
        }
        
        /* KONTEN UTAMA DEFAULT (DESKTOP/LAPTOP) */
        .content-wrapper { 
            margin-left: 260px; 
            min-height: 100vh; 
            width: calc(100% - 260px); 
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .sticky-navbar {
            position: sticky;
            top: 0;
            height: 70px;
            z-index: 1010;
            background-color: #111a22;
            border-bottom: 1px solid #2c3e50;
        }

        .sidebar-nav a { padding: 15px 20px; display: flex; align-items: center; color: #95a5a6; text-decoration: none; transition: 0.3s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { color: #fff; background: rgba(255,255,255,0.05); border-left: 4px solid #3498db; }

        /* KONDISI RESPONSIVE: LAYAR HP & TABLET (MAKSIMAL 991px) */
        @media (max-width: 991.98px) {
            .sidebar-wrapper {
                left: -260px; /* Sembunyikan sidebar ke kiri luar layar secara default */
            }
            .content-wrapper {
                margin-left: 0; /* Konten utama mengambil porsi 100% layar penuh */
                width: 100%;
            }
            /* Tampilkan tombol toggle hamburger di navbar atas saat di HP */
            #sidebarToggleNavbar {
                display: inline-block !important;
            }
            
            /* Ketika sidebar aktif/terbuka di HP */
            body.sidebar-toggled .sidebar-wrapper {
                left: 0; /* Geser sidebar masuk ke dalam layar */
            }
            
            /* Efek overlay gelap pada konten belakang saat sidebar terbuka di HP */
            body.sidebar-toggled .content-wrapper::before {
                content: "";
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.4);
                z-index: 1030;
                transition: all 0.3s ease;
            }
        }

        /* LOGIKA TOGGLE UNTUK VERSI LAPTOP/DESKTOP */
        @media (min-width: 992px) {
            #sidebarToggleNavbar { display: none; } /* Sembunyikan tombol di navbar pada laptop */
            
            body.sidebar-toggled .sidebar-wrapper { left: -260px; }
            body.sidebar-toggled .content-wrapper { margin-left: 0; width: 100%; }
        }

        @keyframes ring {
            0%, 100% { transform: rotate(0); }
            10%, 30%, 50%, 70%, 90% { transform: rotate(10deg); }
            20%, 40%, 60%, 80% { transform: rotate(-10deg); }
        }
        .fa-bell-animation { animation: ring 2.5s infinite ease-in-out; }
        @keyframes pulse-bg {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }
        .animate-pulse { animation: pulse-bg 1.8s infinite; }
        .transform-hover:hover { transform: translateY(-2px); transition: 0.2s; }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar-wrapper text-white">
        <div class="sidebar-brand">
            <button class="btn btn-link text-light border-0 p-0 me-3 shadow-none" id="sidebarToggleSidebar">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            
            <div style="line-height: 1.1;">
                <span class="d-block fw-bold text-info" style="font-size: 15px; letter-spacing: 0.5px;">ADMIN SYSTEM</span>
                <small class="text-white-50 fw-semibold d-block" style="font-size: 10px; text-transform: uppercase; margin-top: 1px;">Sistem Logistik Gudang</small>
            </div>
        </div>
        
        <div class="sidebar-nav d-flex flex-column mt-3">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt me-3"></i> Beranda</a>
            <a href="{{ route('admin.petugas.index') }}" class="{{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}"><i class="fas fa-users me-3"></i> Data Petugas</a>
            <a href="{{ route('admin.supplier.index') }}" class="{{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}"><i class="fas fa-truck me-3"></i> Data Supplier</a>
            <a href="{{ route('admin.barang.index') }}" class="{{ request()->routeIs('admin.barang.*') ? 'active' : '' }}"><i class="fas fa-boxes me-3"></i> Data Master Barang</a>
            <a href="{{ route('admin.log-pengambilan.index') }}" class="{{ request()->routeIs('admin.log-pengambilan.*') ? 'active' : '' }}"><i class="fas fa-history me-3"></i> Log Pengambilan ATK</a>
            <a href="{{ route('admin.peminjaman.index') }}" class="{{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}"><i class="fas fa-boxes me-3"></i> Peminjaman Aset Kantor</a>
            <a href="{{ route('admin.rak.index') }}" class="{{ request()->routeIs('admin.rak.*') ? 'active' : '' }}"><i class="fas fa-layer-group me-3"></i> Data Rak</a>
            <a href="{{ route('admin.barang-masuk.index') }}" class="{{ request()->routeIs('admin.barang-masuk.*') ? 'active' : '' }}"><i class="fas fa-cart-plus me-3"></i> Data Barang Masuk</a>
            <a href="{{ route('admin.barang_keluar.index') }}" class="{{ request()->routeIs('admin.barang_keluar.*') ? 'active' : '' }}"><i class="fas fa-box-open me-3"></i> Data Barang Keluar</a>
            <a href="{{ route('admin.validasi.index') }}" class="border-top border-secondary mt-2 pt-2 {{ request()->routeIs('admin.validasi.*') ? 'active' : '' }}"><i class="fas fa-check-double me-3"></i> Validasi Ajuan</a>
            <a href="{{ route('admin.chatbot.index') }}" class="{{ request()->routeIs('admin.chatbot.*') ? 'active' : '' }}"><i class="fas fa-robot me-3"></i> Asisten Chatbot AI</a>
        </div>
    </div>

    <!-- AREA KONTEN UTAMA -->
    <div class="content-wrapper">
        
        <!-- NAVBAR ATAS -->
        <div class="d-flex justify-content-between align-items-center px-4 sticky-navbar">
            <div class="d-flex align-items-center">
                <!-- Tombol ini otomatis muncul di HP jika sidebar tertutup -->
                <button class="btn btn-dark border-0 me-3 shadow-sm text-light" id="sidebarToggleNavbar" style="display: none;">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
            </div>
            
            <div class="dropdown">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle text-white fw-bold" href="#" role="button" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                    @if(Auth::user()->foto)
                        <img src="{{ asset('img/' . Auth::user()->foto) }}" alt="Admin" class="rounded-circle me-2" width="38" height="38" style="object-fit: cover; border: 2px solid #3498db;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? Auth::user()->nama) }}&background=0D6EFD&color=fff&size=38" class="rounded-circle me-2">
                    @endif
                    <div class="me-2 d-none d-md-block">
                        <span class="d-block lh-1 text-white text-end fw-bold">{{ Auth::user()->name ?? Auth::user()->nama ?? 'Administrator' }}</span>
                        <small class="text-warning d-block text-end fw-normal mt-1" style="font-size: 11px;">As a : Admin</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2" aria-labelledby="dropdownUser">
                    <li>
                        <div class="dropdown-header text-dark fw-bold border-bottom pb-2 mb-2">
                            <i class="fas fa-id-card me-2 text-primary"></i>Info Akun
                            <small class="d-block text-muted fw-normal mt-1">Username: {{ Auth::user()->username }}</small>
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item small text-dark mb-1" href="{{ route('admin.profil.index') }}">
                            <i class="fas fa-user-cog me-2 text-primary"></i> Profil Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="px-2" id="logout-form">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger rounded" onclick="return confirm('Yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar Sistem
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- BINDING KONTEN DARI VIEW LAIN -->
        <div class="p-3 p-md-4 flex-grow-1">
            @yield('konten')
        </div>

    </div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toggleSidebar = (e) => {
        e.stopPropagation();
        document.body.classList.toggle('sidebar-toggled');
    };

    document.getElementById('sidebarToggleSidebar').addEventListener('click', toggleSidebar);
    document.getElementById('sidebarToggleNavbar').addEventListener('click', toggleSidebar);

    // Kunci Tambahan: Klik di area luar sidebar untuk menutup otomatis saat di layar HP
    document.addEventListener('click', function(e) {
        const sidebar = document.querySelector('.sidebar-wrapper');
        const btnNavbar = document.getElementById('sidebarToggleNavbar');
        
        if (document.body.classList.contains('sidebar-toggled') && window.innerWidth <= 991.98) {
            if (!sidebar.contains(e.target) && !btnNavbar.contains(e.target)) {
                document.body.classList.remove('sidebar-toggled');
            }
        }
    });
</script>
</body>
</html>