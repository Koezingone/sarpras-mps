<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Sarpras App') }}</title>

    {{-- CORE SB ADMIN 2 --}}
    <link href="https://startbootstrap.github.io/startbootstrap-sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <style>
        /* =============================================
           GLOBAL FIXES (Semua Layar)
        ============================================== */
        
        /* 1. PASTIKAN TOMBOL TOGGLER SELALU MUNCUL & BISA DIKLIK */
        #sidebarToggleTop {
            display: inline-block !important; /* Jangan pernah hide tombol ini */
            position: relative;
            z-index: 2000; /* Pastikan di atas elemen lain di topbar */
        }

        /* 2. PADDING KONTEN DEFAULT (Untuk Desktop) */
        #content {
            padding-top: 80px; 
        }

        /* =============================================
           DESKTOP & TABLET LAYOUT (Layar >= 768px)
           Hanya di sini kita mainkan Fixed Sidebar custom
        ============================================== */
        @media (min-width: 768px) {
            
            /* Sidebar Fixed */
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 1030;
            }

            /* Topbar Fixed */
            .topbar {
                position: fixed;
                top: 0;
                left: 225px; /* Lebar default sidebar */
                width: calc(100% - 225px);
                z-index: 1040;
                transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* Wrapper Offset */
            #content-wrapper {
                margin-left: 225px;
                min-height: 100vh;
                transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* STATE: Sidebar Tertutup (Collapsed) di Desktop */
            body.sidebar-toggled .topbar {
                left: 104px !important; 
                width: calc(100% - 104px) !important;
            }

            body.sidebar-toggled #content-wrapper {
                margin-left: 104px !important;
            }
        }

        /* =============================================
           MOBILE LAYOUT (Layar < 768px)
           Reset total ke behavior native SB Admin 2
        ============================================== */
        @media (max-width: 767.98px) {
            
            /* 1. RESET PADDING KONTEN (Topbar scroll biasa di HP) */
            #content {
                padding-top: 0 !important;
            }
            
            /* 2. RESET TOPBAR (Kembali ke flow normal) */
            .topbar {
                position: relative !important;
                left: 0 !important;
                width: 100% !important;
                margin-left: 0 !important;
                z-index: 1000; /* Standard z-index */
            }

            /* 3. RESET WRAPPER (Hapus margin kiri) */
            #content-wrapper {
                margin-left: 0 !important;
            }

            /* PENTING: JANGAN override .sidebar di sini.
               Biarkan CSS bawaan SB Admin 2 yang mengurus sidebar mobile 
               (yang menggunakan transform/overlay hidden). */
        }
    </style>

    @stack('styles')
</head>

<body id="page-top">

    <div id="wrapper">

        {{-- SIDEBAR --}}
        @include('layouts.sidebar')

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                {{-- TOPBAR --}}
                @include('layouts.topbar')

                {{-- PAGE CONTENT --}}
                @yield('content')

            </div>

            {{-- FOOTER --}}
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="text-center my-auto">
                        <span>&copy; {{ date('Y') }} M.W & K.I</span>
                    </div>
                </div>
            </footer>

        </div>

    </div>
    {{-- End of Wrapper --}}


    {{-- ========================================================== --}}
    {{-- KOMPONEN TAMBAHAN (SCROLL TOP & LOGOUT MODAL)              --}}
    {{-- ========================================================== --}}

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Yakin ingin keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Logout" di bawah jika Anda siap untuk mengakhiri sesi ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    
                    {{-- Form Logout Laravel --}}
                    <a class="btn btn-primary" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{-- SB ADMIN 2 CORE SCRIPTS --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SB Admin 2 JS Native -->
    <script src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/js/sb-admin-2.min.js"></script>

    <script>
        // Konfigurasi Ukuran & Breakpoint
        const SB_OPEN_WIDTH = '225px';
        const SB_CLOSED_WIDTH = '104px';
        const MEDIA_BREAKPOINT = 768;

        /**
         * Cek apakah user di mode Mobile
         */
        function isMobile() {
            return $(window).width() < MEDIA_BREAKPOINT;
        }

        /**
         * Logic Layout Khusus Desktop
         */
        function applyDesktopLayout() {
            if (isMobile()) return; // Stop jika mobile

            const isToggled = $('body').hasClass('sidebar-toggled');
            const targetMargin = isToggled ? SB_CLOSED_WIDTH : SB_OPEN_WIDTH;
            const targetWidth = 'calc(100% - ' + targetMargin + ')';

            $('#content-wrapper').css('margin-left', targetMargin);
            $('.topbar').css({
                'left': targetMargin,
                'width': targetWidth
            });

            // Simpan status desktop
            localStorage.setItem('sidebar-toggled', isToggled);
        }

        /**
         * 1. EVENT: DOCUMENT READY
         */
        $(document).ready(function() {
            if (isMobile()) {
                // --- MODE MOBILE ---
                // Paksa hapus kelas toggled agar sidebar TERSEMBUNYI saat load awal
                // Di mobile: .sidebar-toggled = Sidebar Muncul (Overlay)
                // Jadi kita remove agar dia hidden.
                $('body').removeClass('sidebar-toggled');
                $('.sidebar').removeClass('toggled');
                
                // Bersihkan style inline sisa desktop
                $('#content-wrapper').removeAttr('style');
                $('.topbar').removeAttr('style');
            } else {
                // --- MODE DESKTOP ---
                const savedState = localStorage.getItem('sidebar-toggled');
                
                if (savedState === 'true') {
                    $('body').addClass('sidebar-toggled');
                    $('.sidebar').addClass('toggled');
                } else {
                    $('body').removeClass('sidebar-toggled');
                    $('.sidebar').removeClass('toggled');
                }
                
                applyDesktopLayout();
            }
        });

        /**
         * 2. EVENT: CLICK TOGGLER
         */
        $(document).on('click', '#sidebarToggle, #sidebarToggleTop', function(e) {
            if (isMobile()) {
                // Di Mobile, biarkan script native SB Admin 2 bekerja.
                // Dia akan toggle class 'sidebar-toggled' di body yang memicu overlay.
            } else {
                // Di Desktop, sesuaikan layout setelah delay animasi
                setTimeout(function() {
                    applyDesktopLayout();
                }, 50);
            }
        });

        /**
         * 3. EVENT: RESIZE WINDOW
         */
        $(window).resize(function() {
            if (isMobile()) {
                // Reset ke native mobile
                $('#content-wrapper').removeAttr('style');
                $('.topbar').removeAttr('style');
                $('body').removeClass('sidebar-toggled');
                $('.sidebar').removeClass('toggled');
            } else {
                // Kembalikan ke layout desktop
                applyDesktopLayout();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>