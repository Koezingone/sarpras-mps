@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary text-center">
                        <i class="fas fa-calendar-alt mr-2"></i> Pilih Jenis Pengecekan
                    </h6>
                </div>
                <div class="card-body text-center">

                    {{-- INFO BARANG DARI DATABASE --}}
                    <div class="alert alert-info shadow-sm mb-4 text-left">
                        <div class="row">
                            <div class="col-md-2 text-center">
                                <i class="fas fa-cube fa-3x mt-2"></i>
                            </div>
                            <div class="col-md-10">
                                <h5 class="font-weight-bold mb-1">{{ $item->nama_aset }}</h5>
                                <p class="mb-0">Lokasi: {{ $item->lokasi }}</p>
                                <small class="text-muted">Kode QR: {{ $item->kode_qr }} | Tipe: {{ $item->tipe_sarpras }}</small>
                            </div>
                        </div>
                    </div>

                    <p class="mb-4 font-weight-bold">Frekuensi Laporan:</p>

                    <div class="row justify-content-center">

                        {{-- Opsi 1: Cek Harian --}}
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('checklist.form', ['code' => $item->kode_qr, 'jenis_cek' => 'Harian']) }}"
                                class="card btn btn-outline-success h-100 py-4 shadow-sm">
                                <h5><i class="fas fa-sun mr-2"></i> Harian</h5>
                                <small>Pengecekan rutin setiap hari (Daily).</small>
                            </a>
                        </div>

                        {{-- Opsi 2: Cek Mingguan --}}
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('checklist.form', ['code' => $item->kode_qr, 'jenis_cek' => 'Mingguan']) }}"
                                class="card btn btn-outline-warning h-100 py-4 shadow-sm">
                                <h5><i class="fas fa-calendar-week mr-2"></i> Mingguan</h5>
                                <small>Pengecekan berkala setiap minggu (Weekly).</small>
                            </a>
                        </div>

                        {{-- Opsi 3: Cek Bulanan --}}
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('checklist.form', ['code' => $item->kode_qr, 'jenis_cek' => 'Bulanan']) }}"
                                class="card btn btn-outline-primary h-100 py-4 shadow-sm">
                                <h5><i class="fas fa-calendar-alt mr-2"></i> Bulanan</h5>
                                <small>Pengecekan lengkap setiap bulan (Monthly).</small>
                            </a>
                        </div>

                    </div>

                    <hr>
                    <a href="{{ route('checklist.scan') }}" class="btn btn-sm btn-secondary mt-2">
                        <i class="fas fa-arrow-left mr-1"></i> Scan Ulang
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection