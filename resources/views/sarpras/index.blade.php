@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header Halaman --}}
    <h1 class="h3 mb-2 text-gray-800">Master Data Aset Sarpras</h1>
    <p class="mb-4">Kelola data aset, lokasi penempatan, dan kode QR di sini.</p>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="card shadow mb-4">

        {{-- HEADER CARD: SEARCH & ADD BUTTON --}}
        <div class="card-header py-3 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Daftar Aset Terdaftar</h6>

            <div class="d-flex w-100 w-md-auto justify-content-end align-items-center">

                {{-- Form Pencarian --}}
                <form action="{{ route('sarpras.index') }}" method="GET" class="form-inline mr-2 flex-grow-1 flex-md-grow-0">
                    <div class="input-group input-group-sm w-100">
                        <input type="text" name="search" class="form-control bg-light border-0 small"
                            placeholder="Cari nama/QR..." aria-label="Search" value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Tombol Tambah (Semua Role Bisa Tambah) --}}
                <a href="{{ route('sarpras.create') }}" class="btn btn-sm btn-primary shadow-sm text-nowrap">
                    <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Baru
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center" style="width: 5%">No</th>
                            <th style="width: 15%">Kode QR</th>
                            <th style="width: 30%">Nama Aset</th>
                            <th>Lokasi</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center" style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $index => $item)
                        <tr>
                            {{-- Penomoran Pagination --}}
                            <td class="align-middle text-center">{{ $items->firstItem() + $index }}</td>

                            <td class="align-middle">
                                <span class="badge badge-light border px-2 py-1" style="font-family: monospace; font-size: 0.9em;">
                                    <i class="fas fa-qrcode mr-1 text-dark"></i> {{ $item->kode_qr }}
                                </span>
                            </td>

                            <td class="align-middle font-weight-bold text-primary">{{ $item->nama_aset }}</td>

                            <td class="align-middle">
                                <i class="fas fa-map-marker-alt text-danger mr-1 small"></i> {{ $item->lokasi }}
                            </td>

                            <td class="align-middle text-center">
                                @php
                                $badgeClass = 'secondary';
                                if($item->tipe_sarpras == 'Pompa') $badgeClass = 'danger';
                                elseif($item->tipe_sarpras == 'Tangki') $badgeClass = 'warning text-dark';
                                elseif($item->tipe_sarpras == 'Meter') $badgeClass = 'info';
                                elseif($item->tipe_sarpras == 'Genset') $badgeClass = 'success';
                                @endphp
                                <span class="badge badge-{{ $badgeClass }} px-2 py-1">{{ $item->tipe_sarpras }}</span>
                            </td>

                            <td class="text-center align-middle">
                                <div class="btn-group" role="group">

                                    {{-- 1. Tombol Print (Semua Role) --}}
                                    <a href="{{ route('sarpras.print', $item->id) }}" target="_blank" class="btn btn-info btn-sm" title="Cetak QR Code">
                                        <i class="fas fa-print"></i>
                                    </a>

                                    {{-- 2. Tombol Edit (Semua Role) --}}
                                    <a href="{{ route('sarpras.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- 3. Tombol Hapus (HANYA Admin & Supervisor) --}}
                                    @if(in_array(auth()->user()->role, ['Admin', 'Supervisor']))
                                    <form action="{{ route('sarpras.destroy', $item->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('PERINGATAN!\n\nMenghapus aset {{ $item->nama_aset }} akan menghapus seluruh RIWAYAT CHECKLIST terkait.\n\nApakah Anda yakin?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-folder-open fa-3x text-gray-300"></i>
                                </div>
                                <h6 class="text-gray-500 font-weight-bold">Data Aset Belum Tersedia</h6>
                                <p class="text-muted small">Silakan tambahkan data aset baru untuk memulai.</p>
                                <a href="{{ route('sarpras.create') }}" class="btn btn-primary btn-sm mt-2 shadow-sm">
                                    <i class="fas fa-plus mr-1"></i> Tambah Data Sekarang
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- FOOTER CARD: PAGINATION --}}
            <div class="row mt-3 align-items-center">
                {{-- Kiri: Info Jumlah Data --}}
                <div class="col-md-5 col-12 text-center text-md-left mb-2 mb-md-0">
                    <span class="small text-muted">
                        Menampilkan {{ $items->firstItem() ?? 0 }} s/d {{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} data
                    </span>
                </div>

                {{-- Kanan: Tombol Halaman --}}
                <div class="col-md-7 col-12">
                    <div class="d-flex justify-content-center justify-content-md-end">
                        {{ $items->withQueryString()->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection