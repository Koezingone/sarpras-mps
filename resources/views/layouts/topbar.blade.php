<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    {{-- Toggle Sidebar --}}
    <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    {{-- LOGIKA SEDERHANA UNTUK NOTIFIKASI (Laporan ada catatan hari ini) --}}
    @php
    $notifCount = \App\Models\Checklist::whereDate('created_at', now())
    ->whereNotNull('keterangan_umum')
    ->where('keterangan_umum', '!=', '')
    ->count();
    @endphp

    <ul class="navbar-nav ml-auto">

        {{-- ALERT CENTER --}}
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>

                {{-- Counter Notifikasi --}}
                @if($notifCount > 0)
                <span class="badge badge-danger badge-counter">{{ $notifCount }}</span>
                @endif
            </a>

            {{-- Dropdown Notifikasi --}}
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header">
                    Notifikasi Harian
                </h6>

                @if($notifCount > 0)
                <a class="dropdown-item d-flex align-items-center" href="{{ route('laporan.rusak') }}">
                    <div class="mr-3">
                        <div class="icon-circle bg-warning">
                            <i class="fas fa-exclamation-triangle text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-500">{{ date('d F Y') }}</div>
                        <span class="font-weight-bold">Ada {{ $notifCount }} laporan dengan catatan/temuan hari ini!</span>
                    </div>
                </a>
                @else
                <a class="dropdown-item d-flex align-items-center" href="#">
                    <div class="mr-3">
                        <div class="icon-circle bg-success">
                            <i class="fas fa-check text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-500">{{ date('d F Y') }}</div>
                        Tidak ada laporan temuan hari ini. Aman!
                    </div>
                </a>
                @endif

                <a class="dropdown-item text-center small text-gray-500" href="{{ route('laporan.index') }}">Lihat Semua Laporan</a>
            </div>
        </li>

        <div class="topbar-divider d-none d-sm-block"></div>

        {{-- USER INFORMATION --}}
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    {{ Auth::user()->nama ?? 'User' }}
                    <small class="d-block text-right">({{ Auth::user()->role ?? 'Guest' }})</small>
                </span>
                <img class="img-profile rounded-circle"
                    src="{{ asset('assets/img/undraw_profile.svg') }}">
            </a>

            {{-- Dropdown User --}}
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">

                {{-- Link ke Profile --}}
                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile Saya
                </a>

                <div class="dropdown-divider"></div>

                {{-- Logout Trigger --}}
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>

    </ul>

</nav>