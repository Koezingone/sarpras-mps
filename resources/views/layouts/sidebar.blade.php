<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-fw fa-clipboard-check"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Sarpras App</div>
    </a>

    <hr class="sidebar-divider my-0">

    {{-- Dashboard (SEMUA BISA AKSES) --}}
    <li class="nav-item {{ Request::routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    {{--
        1. MENU OPERASIONAL (SCAN) 
        Dibuka untuk: Pegawai Lapangan, Supervisor, Admin (Semua yang operasional)
    --}}
    <div class="sidebar-heading">Aksi Utama</div>
    <li class="nav-item {{ Request::routeIs('checklist.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('checklist.scan') }}">
            <i class="fas fa-fw fa-qrcode"></i>
            <span>Mulai Checklist</span>
        </a>
    </li>
    <hr class="sidebar-divider">


    {{--
        2. MENU MASTER DATA 
    --}}
    <div class="sidebar-heading">Master Data</div>

    {{-- A. KELOLA DATA ASET (SEMUA BOLEH: Admin, Supervisor, Pegawai) --}}
    <li class="nav-item {{ Request::is('sarpras*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('sarpras.index') }}">
            <i class="fas fa-fw fa-cubes"></i>
            <span>Kelola Data Aset</span>
        </a>
    </li>

    {{-- B. MASTER CHECKLIST (HANYA Admin & Supervisor. Pegawai TIDAK BOLEH) --}}
    @if(in_array(auth()->user()->role, ['Admin', 'Supervisor']))
    <li class="nav-item {{ Request::routeIs('master-checklist.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('master-checklist.index') }}">
            <i class="fas fa-list-alt"></i>
            <span>Master Checklist</span>
        </a>
    </li>
    @endif

    {{-- C. KELOLA USER (HANYA Admin. Supervisor & Pegawai TIDAK BOLEH) --}}
    @if(auth()->user()->role === 'Admin')
    <li class="nav-item {{ Request::routeIs('kelola-user.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('kelola-user.index') }}">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>Kelola User</span>
        </a>
    </li>
    @endif

    <hr class="sidebar-divider">

    {{--
        3. LAPORAN & HASIL (SEMUA BOLEH LIHAT) 
    --}}
    <div class="sidebar-heading">Laporan & Hasil</div>

    <li class="nav-item {{ Request::is('laporan*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
            aria-expanded="{{ Request::is('laporan*') ? 'true' : 'false' }}" aria-controls="collapseLaporan">
            <i class="fas fa-fw fa-file-alt"></i>
            <span>Laporan Sarpras</span>
        </a>
        <div id="collapseLaporan" class="collapse {{ Request::is('laporan*') ? 'show' : '' }}" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Berdasarkan Periode:</h6>
                <a class="collapse-item {{ Request::routeIs('laporan.harian') ? 'active' : '' }}" href="{{ route('laporan.harian') }}">Harian</a>
                <a class="collapse-item {{ Request::routeIs('laporan.mingguan') ? 'active' : '' }}" href="{{ route('laporan.mingguan') }}">Mingguan</a>
                <a class="collapse-item {{ Request::routeIs('laporan.bulanan') ? 'active' : '' }}" href="{{ route('laporan.bulanan') }}">Bulanan</a>
                <a class="collapse-item {{ Request::routeIs('laporan.semester') ? 'active' : '' }}" href="{{ route('laporan.semester') }}">Semesteran</a>
                <a class="collapse-item {{ Request::routeIs('laporan.tahunan') ? 'active' : '' }}" href="{{ route('laporan.tahunan') }}">Tahunan</a>

                <div class="collapse-divider"></div>

                <h6 class="collapse-header">Berdasarkan Kondisi:</h6>
                <a class="collapse-item {{ Request::routeIs('laporan.rusak') ? 'active' : '' }}" href="{{ route('laporan.rusak') }}">Laporan Rusak</a>
                <a class="collapse-item {{ Request::routeIs('laporan.bagus') ? 'active' : '' }}" href="{{ route('laporan.bagus') }}">Laporan Bagus</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>