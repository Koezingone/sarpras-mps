@extends('layouts.app')

@section('content')

@php
use App\Models\Sarpras;
use App\Models\Checklist;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

$user = Auth::user();
$userRole = $user->role ?? 'Guest';
$userName = $user->nama ?? 'User';

// FLAGS: buat lebih mudah atur siapa yang melihat apa
$isAdmin = ($userRole === 'Admin');
$isPegawaiView = ($userRole === 'Pegawai Lapangan') || $isAdmin;
$isSupervisorView = ($userRole === 'Supervisor') || $isAdmin;

// A. DATA UMUM
$totalAset = Sarpras::count();
$totalLokasi = Sarpras::distinct('lokasi')->count('lokasi');

// Ambil SEMUA aset yang punya koordinat untuk Peta
$mapAssets = Sarpras::where('koordinat_x', '>', 0)->get();

// B. DATA UNTUK SUPERVISOR (juga terlihat oleh Admin)
$sudahDicek = Checklist::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
$asetRusak = Checklist::whereNotNull('keterangan_umum')->where('keterangan_umum', '!=', '')->count();
$persenBulan = ($totalAset > 0) ? ($sudahDicek / $totalAset) * 100 : 0;
if($persenBulan > 100) $persenBulan = 100;
$recentFeeds = Checklist::with(['sarpras', 'pegawai'])->latest()->take(5)->get();

// C. DATA UNTUK PEGAWAI LAPANGAN (juga tersedia saat Admin melihat)
$targetHarian = 10;
$capaianHarian = Checklist::where('pegawai_id', $user->id)->whereDate('created_at', date('Y-m-d'))->count();
$persenHarian = ($targetHarian > 0) ? ($capaianHarian / $targetHarian) * 100 : 0;
if($persenHarian > 100) $persenHarian = 100;
$myHistory = Checklist::with('sarpras')->where('pegawai_id', $user->id)->latest()->take(5)->get();
@endphp

<div class="container-fluid">

    {{-- Heading Halaman --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Dashboard {{ $userRole }}</h1>
            <small class="text-muted">Selamat datang kembali, {{ $userName }}!</small>
        </div>

        @if($isSupervisorView)
        <a href="{{ route('laporan.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-file-alt fa-sm text-white-50 mr-1"></i> Lihat Laporan Lengkap
        </a>
        @endif
    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-left-success shadow-sm" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row">

        {{-- ============================================================ --}}
        {{-- TAMPILAN PEGAWAI LAPANGAN (ditampilkan juga untuk Admin jika ingin melihat) --}}
        {{-- ============================================================ --}}
        @if ($isPegawaiView)

        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow mb-4 border-bottom-primary h-100">
                <div class="card-body text-center p-4 d-flex flex-column justify-content-center align-items-center">
                    <div class="mb-4">
                        <i class="fas fa-qrcode fa-5x text-gray-300"></i>
                    </div>
                    <h2 class="text-gray-900 font-weight-bold">Mulai Pengecekan</h2>
                    <p class="lead text-gray-600 mb-4 px-5">
                        Siap bertugas? Gunakan tombol di bawah untuk memindai QR Code aset di lokasi.
                        @if($isAdmin)
                        <br><small class="text-warning">Anda melihat sebagai Admin — aksi scan akan merekam pada akun Admin.</small>
                        @endif
                    </p>
                    <a href="{{ $userRole === 'Pegawai Lapangan' ? route('checklist.scan') : '#' }}" class="btn btn-primary btn-lg shadow px-5 py-3 rounded-pill pulse-button" {{ $userRole !== 'Pegawai Lapangan' ? 'disabled' : '' }}>
                        <i class="fas fa-camera fa-lg mr-2"></i> SCAN QR CODE
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow mb-4 border-left-info">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Target Harian Anda</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="font-weight-bold text-gray-800">{{ $capaianHarian }} / {{ $targetHarian }} Laporan</span>
                        <span class="text-xs font-weight-bold text-info">{{ number_format($persenHarian, 0) }}%</span>
                    </div>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $persenHarian }}%" aria-valuenow="{{ $persenHarian }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="small text-muted mb-0">
                        {{ $capaianHarian >= $targetHarian ? 'Target tercapai! Kerja bagus.' : 'Terus semangat melengkapi target!' }}
                    </p>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center mb-3">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Scan Saya (Bulan Ini)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $myHistory->count() }} Kali</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-history fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat Scan Terakhir --}}
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Scan Terakhir {{ $isAdmin ? '(Akun Anda)' : '' }}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Nama Aset</th>
                                    <th>Lokasi</th>
                                    <th>Hasil</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($myHistory as $log)
                                <tr>
                                    <td>{{ $log->created_at->format('H:i') }} WIB <br> <small class="text-muted">{{ $log->created_at->format('d M Y') }}</small></td>
                                    <td><strong>{{ $log->sarpras->nama_aset }}</strong></td>
                                    <td>{{ $log->sarpras->lokasi }}</td>
                                    <td>
                                        @if(!empty($log->keterangan_umum))
                                        <span class="badge badge-danger">Ada Catatan</span>
                                        @else
                                        <span class="badge badge-success">Bagus</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3">Anda belum melakukan scan hari ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Peta Lokal Pegawai --}}
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Peta Lokasi Aset</h6>
                </div>
                <div class="card-body p-0">
                    <div style="width: 100%; height: 500px; overflow: auto; background: #eee; position: relative;">
                        <div style="position: relative; min-width: 1000px; width: 100%;">
                            <img src="{{ asset('images/map.png') }}"
                                onerror="this.src='https://placehold.co/1200x500/e9ecef/6c757d?text=Denah+Lokasi+Aset'"
                                style="width: 100%; height: auto; display: block;">

                            @foreach($mapAssets as $asset)
                            <div class="marker-pin"
                                data-toggle="modal"
                                data-target="#assetModal"
                                data-nama="{{ $asset->nama_aset }}"
                                data-kode="{{ $asset->kode_qr }}"
                                data-lokasi="{{ $asset->lokasi }}"
                                data-tipe="{{ $asset->tipe_sarpras }}"
                                title="Klik untuk detail"
                                style="left: {{ $asset->koordinat_x }}%; top: {{ $asset->koordinat_y }}%; background: {{ $asset->tipe_sarpras == 'Pompa' ? '#e74a3b' : ($asset->tipe_sarpras == 'Genset' ? '#1cc88a' : '#4e73df') }};">
                                @if($asset->tipe_sarpras == 'Pompa') <i class="fas fa-water"></i>
                                @elseif($asset->tipe_sarpras == 'Genset') <i class="fas fa-bolt"></i>
                                @else <i class="fas fa-cube"></i>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="p-2 text-center small text-muted bg-light border-top">
                        <i class="fas fa-info-circle mr-1"></i> Klik marker untuk detail.
                    </div>
                </div>
            </div>
        </div>

        @endif {{-- akhir pegawai view --}}

        {{-- ============================================================ --}}
        {{-- TAMPILAN SUPERVISOR (ditampilkan juga untuk Admin jika ingin melihat) --}}
        {{-- ============================================================ --}}
        @if ($isSupervisorView)

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Laporan Temuan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $asetRusak }} Laporan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i></div>
                    </div>
                    <a href="{{ route('laporan.rusak') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Cakupan Cek (Bulan Ini)</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ number_format($persenBulan, 0) }}%</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $persenBulan }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto"><i class="fas fa-chart-line fa-2x text-gray-300"></i></div>
                    </div>
                    <a href="{{ route('laporan.bulanan') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Aset Terdaftar</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAset }} Unit</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-cubes fa-2x text-gray-300"></i></div>
                    </div>
                    <a href="{{ route('sarpras.index') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Area Lokasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalLokasi }} Area</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-map-marker-alt fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Live Feed --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Live Feed: 5 Checklist Terbaru</h6>
                    <a href="{{ route('laporan.harian') }}" class="text-xs font-weight-bold text-primary">Lihat Harian</a>
                </div>
                <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table table-striped table-borderless mb-0">
                            <thead class="bg-light sticky-top">
                                <tr>
                                    <th style="width: 25%">Waktu & Petugas</th>
                                    <th>Aset & Lokasi</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentFeeds as $feed)
                                <tr>
                                    <td class="small">
                                        <strong>{{ $feed->created_at->diffForHumans() }}</strong><br>
                                        <i class="fas fa-user-circle"></i> {{ $feed->pegawai->nama ?? 'Unknown' }}
                                    </td>
                                    <td>
                                        <strong>{{ $feed->sarpras->nama_aset }}</strong><br>
                                        <small class="text-muted">{{ $feed->sarpras->lokasi }}</small>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if(!empty($feed->keterangan_umum))
                                        <span class="badge badge-danger">Ada Catatan</span>
                                        @else
                                        <span class="badge badge-success">Bagus</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada aktivitas checklist.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan Bulan Ini --}}
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4 h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Bulan Ini</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <div class="chart-pie pt-4 pb-2 mb-3">
                        <div style="width: 12rem; height: 12rem; border-radius: 50%; border: 15px solid #f8f9fc; border-top-color: #1cc88a; border-left-color: #1cc88a; border-bottom-color: #e74a3b; border-right-color: #36b9cc; display:flex; align-items:center; justify-content:center; position: relative;">
                            <span class="h4 font-weight-bold text-gray-800">{{ $totalAset }}</span>
                            <span class="small text-muted" style="position: absolute; top: 65%;">Aset</span>
                        </div>
                    </div>
                    <div class="text-center small">
                        <span class="mr-2"><i class="fas fa-circle text-success"></i> Bagus</span>
                        <span class="mr-2"><i class="fas fa-circle text-danger"></i> Rusak</span>
                        <span class="mr-2"><i class="fas fa-circle text-info"></i> Belum Cek</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Peta Sebaran Aset Supervisor --}}
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Peta Sebaran Aset</h6>
                </div>
                <div class="card-body p-0">
                    <div style="width: 100%; height: 500px; overflow: auto; background: #eee; position: relative;">
                        <div style="position: relative; min-width: 1000px; width: 100%;">
                            <img src="{{ asset('images/map.png') }}"
                                onerror="this.src='https://placehold.co/1200x500/e9ecef/6c757d?text=Denah+Lokasi+Aset'"
                                style="width: 100%; height: auto; display: block;">

                            @foreach($mapAssets as $asset)
                            <div class="marker-pin"
                                data-toggle="modal"
                                data-target="#assetModal"
                                data-nama="{{ $asset->nama_aset }}"
                                data-kode="{{ $asset->kode_qr }}"
                                data-lokasi="{{ $asset->lokasi }}"
                                data-tipe="{{ $asset->tipe_sarpras }}"
                                title="Klik untuk detail"
                                style="left: {{ $asset->koordinat_x }}%; top: {{ $asset->koordinat_y }}%; background: {{ $asset->tipe_sarpras == 'Pompa' ? '#e74a3b' : ($asset->tipe_sarpras == 'Genset' ? '#1cc88a' : '#4e73df') }};">
                                @if($asset->tipe_sarpras == 'Pompa') <i class="fas fa-water"></i>
                                @elseif($asset->tipe_sarpras == 'Genset') <i class="fas fa-bolt"></i>
                                @else <i class="fas fa-cube"></i>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="p-2 text-center small text-muted bg-light border-top">
                        <i class="fas fa-info-circle mr-1"></i> Klik marker untuk detail.
                    </div>
                </div>
            </div>
        </div>

        @endif {{-- akhir supervisor view --}}

    </div>

</div>

{{-- MODAL DETAIL ASET --}}
<div class="modal fade" id="assetModal" tabindex="-1" role="dialog" aria-labelledby="assetModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="assetModalLabel">Detail Informasi Aset</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-cube fa-4x text-gray-300"></i>
                </div>
                <table class="table table-bordered">
                    <tr>
                        <th width="35%" class="bg-light">Nama Aset</th>
                        <td id="modalNama" class="font-weight-bold text-primary"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Kode QR</th>
                        <td id="modalKode"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Lokasi</th>
                        <td id="modalLokasi"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tipe Aset</th>
                        <td id="modalTipe"></td>
                    </tr>
                </table>
                <div class="text-center mt-3">
                    <small class="text-muted">Untuk melihat riwayat checklist lengkap, silakan scan QR Code aset ini.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .pulse-button {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(78, 115, 223, 0.7);
        }

        70% {
            transform: scale(1.05);
            box-shadow: 0 0 0 10px rgba(78, 115, 223, 0);
        }

        100% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(78, 115, 223, 0);
        }
    }

    .marker-pin {
        position: absolute;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 3px solid white;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.5);
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 10px;
        transition: transform 0.2s;
        transform: translate(-50%, -50%);
    }

    .marker-pin:hover {
        transform: translate(-50%, -50%) scale(1.3);
        z-index: 20;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const markers = document.querySelectorAll('.marker-pin');
        markers.forEach(marker => {
            marker.addEventListener('click', function() {
                const nama = this.getAttribute('data-nama');
                const kode = this.getAttribute('data-kode');
                const lokasi = this.getAttribute('data-lokasi');
                const tipe = this.getAttribute('data-tipe');

                document.getElementById('modalNama').innerText = nama;
                document.getElementById('modalKode').innerText = kode;
                document.getElementById('modalLokasi').innerText = lokasi;
                document.getElementById('modalTipe').innerText = tipe;
            });
        });
    });
</script>
@endpush

@endsection