@extends('layouts.app')

@section('content')

{{-- =========================================================== --}}
{{-- 1. LOGIKA PHP (Data Real-time)                              --}}
{{-- =========================================================== --}}
@php
use App\Models\Checklist;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

// Set Locale Carbon ke Indonesia
Carbon::setLocale('id');
$now = Carbon::now();
$user = Auth::user();
$userRole = $user->role ?? 'Guest';

// A. HITUNG HARIAN (Hari Ini)
$countHarian = Checklist::whereDate('created_at', $now->toDateString())->count();

// B. HITUNG MINGGUAN (Senin - Minggu minggu ini)
$startOfWeek = $now->copy()->startOfWeek();
$endOfWeek = $now->copy()->endOfWeek();
$countMingguan = Checklist::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();

// C. HITUNG BULANAN (Bulan Ini)
$countBulanan = Checklist::whereMonth('created_at', $now->month)
->whereYear('created_at', $now->year)
->count();

// D. HITUNG SEMESTER (Otomatis deteksi Semester 1 atau 2)
$currentMonth = $now->month;
if ($currentMonth <= 6) {
    $semester=1;
    $semStart=1;
    $semEnd=6;
    } else {
    $semester=2;
    $semStart=7;
    $semEnd=12;
    }
    $countSemester=Checklist::whereYear('created_at', $now->year)
    ->whereMonth('created_at', '>=', $semStart)
    ->whereMonth('created_at', '<=', $semEnd)
        ->count();

        // E. HITUNG TAHUNAN (Tahun Ini)
        $countTahunan = Checklist::whereYear('created_at', $now->year)->count();

        // F. HITUNG KONDISI (Total Seumur Hidup)
        $countRusak = Checklist::whereNotNull('keterangan_umum')->where('keterangan_umum', '!=', '')->count();
        $countBagus = Checklist::whereNull('keterangan_umum')->orWhere('keterangan_umum', '')->count();
        @endphp

        <div class="container-fluid">

            <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
                <h1 class="h3 mb-0 text-gray-800">Pusat Laporan Kondisi Sarpras</h1>

                {{-- TOMBOL INI MUNCUL UNTUK ADMIN & SUPERVISOR --}}
                @if(in_array($userRole, ['Admin', 'Supervisor']))
                <a href="{{ route('laporan.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                    <i class="fas fa-file-alt fa-sm text-white-50 mr-1"></i> Lihat Semua Laporan
                </a>
                @endif
            </div>

            <p class="mb-4">Dashboard rekapitulasi hasil checklist sarana dan prasarana.</p>

            {{-- BAGIAN 1: LAPORAN BERDASARKAN PERIODE WAKTU --}}
            <h5 class="h5 mt-4 mb-3 text-gray-800 border-bottom pb-2">
                <i class="fas fa-clock mr-2"></i>Laporan Berdasarkan Periode
            </h5>

            <div class="row">

                {{-- 1. Card HARIAN --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Harian (Hari Ini)
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $countHarian }} Laporan
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-sun fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="{{ route('laporan.harian', ['tanggal' => date('Y-m-d')]) }}" class="btn btn-sm btn-primary mt-3 btn-block">
                                Lihat Harian
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 2. Card MINGGUAN --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Mingguan (Week {{ $now->weekOfYear }})
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $countMingguan }} Laporan
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-week fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="{{ route('laporan.mingguan') }}" class="btn btn-sm btn-success mt-3 btn-block">
                                Lihat Mingguan
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 3. Card BULANAN --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Bulanan ({{ date('F') }})
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $countBulanan }} Laporan
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="{{ route('laporan.bulanan', ['bulan' => date('m'), 'tahun' => date('Y')]) }}" class="btn btn-sm btn-info mt-3 btn-block">
                                Lihat Bulanan
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 4. Card TAHUNAN --}}
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Tahunan ({{ date('Y') }})
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $countTahunan }} Laporan
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="{{ route('laporan.tahunan', ['tahun' => date('Y')]) }}" class="btn btn-sm btn-warning mt-3 btn-block">
                                Lihat Tahunan
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ROW KHUSUS SEMESTER --}}
            <div class="row">
                <div class="col-md-12 mb-4">
                    <div class="card border-left-secondary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                        Semester {{ $semester }} (Bulan {{ $semStart }} - {{ $semEnd }})
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $countSemester }} Laporan Masuk
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-business-time fa-2x text-gray-300"></i>
                                </div>
                                <div class="col-auto ml-4">
                                    <a href="{{ route('laporan.semester') }}" class="btn btn-sm btn-secondary">
                                        <i class="fas fa-eye mr-1"></i> Detail Semester
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            {{-- BAGIAN 2: LAPORAN BERDASARKAN KONDISI --}}
            <h5 class="h5 mt-4 mb-3 text-gray-800 border-bottom pb-2">
                <i class="fas fa-stethoscope mr-2"></i>Laporan Berdasarkan Kondisi
            </h5>

            <div class="row">

                {{-- Card Rusak --}}
                <div class="col-xl-6 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Laporan Temuan / Rusak
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $countRusak }} Aset Perlu Perbaikan
                                    </div>
                                    <small class="text-muted">Memiliki catatan pada kolom keterangan.</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-tools fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="{{ route('laporan.rusak') }}" class="btn btn-sm btn-danger mt-3 btn-block">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Lihat Daftar Rusak
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Card Bagus --}}
                <div class="col-xl-6 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Kondisi Bagus (Normal)
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $countBagus }} Aset Terawat Baik
                                    </div>
                                    <small class="text-muted">Tidak ada catatan kerusakan.</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            <a href="{{ route('laporan.bagus') }}" class="btn btn-sm btn-success mt-3 btn-block">
                                <i class="fas fa-check mr-1"></i> Lihat Daftar Bagus
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @endsection