@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Checklist Sarpras Tahunan</h1>
    <p class="mb-4">Daftar semua sarpras yang telah dicek dalam periode satu tahun terakhir (Per 1 Tahun).</p>

    {{-- CARD FILTER --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">Filter Periode Tahunan</h6>
        </div>
        <div class="card-body">
            <form class="form-inline" method="GET" action="{{ route('laporan.tahunan') }}">

                <label for="filterYear" class="mr-2 font-weight-bold">Pilih Tahun:</label>
                {{-- Input Tahun --}}
                <select name="tahun" id="filterYear" class="form-control mr-3" required>
                    @for ($y = date('Y'); $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                    @endfor
                </select>

                <button type="submit" class="btn btn-warning text-white">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>

                <a href="{{ route('laporan.tahunan') }}" class="btn btn-secondary ml-2">Reset</a>
            </form>
        </div>
    </div>

    {{-- TOMBOL AKSI --}}
    <div class="row mb-3">
        <div class="col-12 text-right">
            {{-- Tombol PDF --}}
            <a href="{{ route('laporan.pdf', ['tahun' => request('tahun', date('Y'))]) }}" class="btn btn-danger shadow-sm">
                <i class="fas fa-file-pdf fa-sm text-white-50"></i> Download PDF
            </a>

            {{-- Tombol Print Browser --}}
            <button class="btn btn-secondary shadow-sm ml-2" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Print Halaman
            </button>
        </div>
    </div>

    {{-- TABEL DATA --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            @php
            $currentYear = request('tahun', date('Y'));
            @endphp
            <h6 class="m-0 font-weight-bold text-warning">Ringkasan Checklist Tahun {{ $currentYear }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Nama Sarpras</th>
                            <th>Lokasi</th>
                            <th>Tanggal Cek Terakhir</th>
                            <th>Kondisi Akhir</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $index => $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $row->sarpras->nama_aset ?? 'Aset Terhapus' }}</strong><br>
                                <small class="text-muted">{{ $row->sarpras->kode_qr ?? '-' }}</small>
                            </td>
                            <td>{{ $row->sarpras->lokasi ?? '-' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y') }}
                            </td>
                            <td>
                                @if($row->keterangan_umum)
                                <span class="badge badge-danger">
                                    <i class="fas fa-times-circle mr-1"></i> Ada Masalah
                                </span>
                                <br><small class="text-danger">"{{ Str::limit($row->keterangan_umum, 25) }}"</small>
                                @else
                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle mr-1"></i> Bagus
                                </span>
                                @endif
                            </td>
                            <td>{{ $row->pegawai->nama ?? 'Unknown' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-5 text-muted">
                                <i class="fas fa-calendar-times fa-3x mb-3"></i><br>
                                Tidak ada data checklist di tahun {{ $currentYear }}.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination jika perlu --}}
        </div>
    </div>

</div>

@endsection