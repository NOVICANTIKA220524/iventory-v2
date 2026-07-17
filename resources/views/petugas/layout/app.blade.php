<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Petugas System')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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
        
        /* Custom Scrollbar Sidebar */
        .sidebar-wrapper::-webkit-scrollbar { width: 6px; }
        .sidebar-wrapper::-webkit-scrollbar-track { background: #111a22; }
        .sidebar-wrapper::-webkit-scrollbar-thumb { background: #2c3e50; border-radius: 10px; }
        .sidebar-wrapper::-webkit-scrollbar-thumb:hover { background: #3498db; }
        
        .sidebar-brand {
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 15px;
            background: #111a22;
            border-bottom: 1px solid #2c3e50;
        }
        
        /* AREA KONTEN KANAN DEFAULT (DESKTOP/LAPTOP) */
        .content-wrapper { 
            margin-left: 260px; 
            min-height: 100vh; 
            width: calc(100% - 260px); 
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR ATAS */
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

        /* STYLE CARD DASHBOARD */
        .card-stat {
            border: none;
            border-radius: 15px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 25px;
        }
        .card-stat:hover { transform: translateY(-5px); }
        .card-stat .card-body {
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 2;
            position: relative;
        }
        .stat-value { font-size: 32px; font-weight: 700; }
        .stat-label { font-size: 14px; opacity: 0.9; text-transform: uppercase; }
        .bg-blue { background: linear-gradient(45deg, #2980b9, #3498db); }
        .bg-orange { background: linear-gradient(45deg, #e67e22, #f39c12); }
        .bg-green { background: linear-gradient(45deg, #27ae60, #2ecc71); }

        footer {
            background: #fff;
            padding: 20px;
            text-align: center;
            color: #7f8c8d;
            border-top: 1px solid #eee;
            margin-top: auto;
        }

        /* MEDIA QUERIES RESPONSIVE: KHUSUS LAYAR HP & TABLET (MAX 991.98px) */
        @media (max-width: 991.98px) {
            .sidebar-wrapper {
                left: -260px; /* Sembunyikan sidebar ke kiri luar frame */
            }
            .content-wrapper {
                margin-left: 0; /* Konten menggunakan porsi penuh layar */
                width: 100%;
            }
            #sidebarToggleNavbar {
                display: inline-block !important; /* Paksa tombol hamburger muncul di navbar HP */
            }
            
            /* Kondisi ketika menu sidebar dibuka di HP */
            body.sidebar-toggled .sidebar-wrapper {
                left: 0;
            }
            
            /* Lapisan gelap transparan di belakang menu saat aktif di mobile */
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

        /* BREAKPOINT TAMPILAN LAPTOP/DESKTOP */
        @media (min-width: 992px) {
            #sidebarToggleNavbar { display: none; } /* Sembunyikan tombol hamburger navbar */
            
            body.sidebar-toggled .sidebar-wrapper { left: -260px; }
            body.sidebar-toggled .content-wrapper { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR NAVIGATION -->
    <div class="sidebar-wrapper text-white">
        <div class="sidebar-brand d-flex align-items-center">
            <button class="btn btn-link text-light border-0 p-0 me-2 shadow-none" id="sidebarToggleSidebar">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            
            <div style="line-height: 1.1;">
                <span class="d-block fw-bold text-info" style="font-size: 14px; letter-spacing: 0.5px;">INVENTORY SYSTEM</span>
                <small class="text-white-50 fw-semibold d-block" style="font-size: 9px; text-transform: uppercase; margin-top: 1px;">Sistem Logistik Gudang</small>
            </div>
        </div>
        
        <div class="sidebar-nav d-flex flex-column mt-2">
            <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt me-3"></i> Beranda
            </a>
            <a href="{{ route('petugas.barang-masuk.index') }}" class="{{ request()->routeIs('petugas.barang-masuk.*') ? 'active' : '' }}">
                <i class="fas fa-cart-arrow-down me-3"></i> Data Barang Masuk
            </a>
            <a href="{{ route('petugas.pengambilan.index') }}" class="{{ request()->routeIs('petugas.pengambilan.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding me-3"></i> Pengambilan ATK / Mandiri
            </a>
            <a href="{{ route('petugas.peminjaman.index') }}" class="{{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}">
                <i class="fas fa-boxes-packing me-3"></i> Peminjaman Aset Kantor
            </a>
            <a href="{{ route('petugas.ajuan.index') }}" class="{{ request()->routeIs('petugas.ajuan.*') ? 'active' : '' }}">
                <i class="fas fa-gift me-3"></i> Data Ajuan Pengadaan Barang
            </a>
            <a href="{{ route('petugas.chatbot.index') }}" class="{{ request()->routeIs('petugas.chatbot.*') ? 'active' : '' }}">
                <i class="fas fa-comments text-info me-3"></i> Asisten Chatbot AI
            </a>
        </div>
    </div>

    <!-- AREA UTAMA HAK AKSES KANAN -->
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center px-4 sticky-navbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-dark border-0 me-3 shadow-sm text-light" id="sidebarToggleNavbar" style="display: none;">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
            </div>
            
            <div class="dropdown">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle text-white fw-bold" href="#" role="button" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                    @if(Auth::guard('petugas')->user() && Auth::guard('petugas')->user()->foto)
                        <img src="{{ asset('img/petugas/' . Auth::guard('petugas')->user()->foto) }}" alt="Petugas" class="rounded-circle me-2" width="38" height="38" style="object-fit: cover; border: 2px solid #3498db;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('petugas')->user()->nama ?? 'Petugas') }}&background=0D6EFD&color=fff&size=38" class="rounded-circle me-2">
                    @endif
                    <div class="me-2 d-none d-md-block">
                        <span class="d-block lh-1 text-white text-end fw-bold">{{ Auth::guard('petugas')->user()->nama ?? 'Petugas System' }}</span>
                        <small class="text-warning d-block text-end fw-normal mt-1" style="font-size: 11px;">As a : Petugas</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2" aria-labelledby="dropdownUser">
                    <li>
                        <div class="dropdown-header text-dark fw-bold border-bottom pb-2 mb-2">
                            <i class="fas fa-id-card me-2 text-primary"></i>Info Akun
                            <small class="d-block text-muted fw-normal mt-1">Username: {{ Auth::guard('petugas')->user()->username ?? '' }}</small>
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item small text-dark mb-1" href="{{ route('petugas.profil.index') }}">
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

        <!-- TEMPAT KONTEN INNER KELUAR -->
        <div class="p-3 p-md-4 flex-grow-1">
            @yield('konten')
        </div>

        <footer>
            <p class="mb-0">Copyright &copy; {{ date('Y') }} <strong>Novi Cantika</strong>. All rights reserved</p>
        </footer>
    </div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: true, duration: 800 });

    const toggleSidebar = (e) => {
        e.stopPropagation();
        document.body.classList.toggle('sidebar-toggled');
    };

    document.getElementById('sidebarToggleSidebar').addEventListener('click', toggleSidebar);
    document.getElementById('sidebarToggleNavbar').addEventListener('click', toggleSidebar);

    // Otomatis menutup sidebar kembali jika user mengklik area konten utama saat di HP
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