@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Checklist Sarpras Semesteran</h1>
    <p class="mb-4">Daftar semua sarpras yang telah dicek dalam rentang periode yang dipilih.</p>

    {{-- CARD FILTER --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">Filter Periode</h6>
        </div>
        <div class="card-body">
            <form class="form-inline" method="GET" action="{{ route('laporan.semester') }}">

                <label class="mr-2 font-weight-bold">Dari:</label>
                {{-- Input Start Date (Default: 6 bulan lalu) --}}
                <input type="month" name="start_date" class="form-control mr-3"
                    value="{{ request('start_date', date('Y-m', strtotime('-6 months'))) }}" required>

                <label class="mr-2 font-weight-bold">Sampai:</label>
                {{-- Input End Date (Default: Bulan ini) --}}
                <input type="month" name="end_date" class="form-control mr-3"
                    value="{{ request('end_date', date('Y-m')) }}" required>

                <button type="submit" class="btn btn-info">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>

                <a href="{{ route('laporan.semester') }}" class="btn btn-secondary ml-2">Reset</a>
            </form>
        </div>
    </div>

    {{-- TOMBOL AKSI --}}
    <div class="row mb-3">
        <div class="col-12 text-right">
            {{-- Tombol PDF --}}
            <a href="{{ route('laporan.pdf', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="btn btn-danger shadow-sm">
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
            $start = request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->translatedFormat('F Y') : 'Awal';
            $end = request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->translatedFormat('F Y') : 'Akhir';
            @endphp
            <h6 class="m-0 font-weight-bold text-info">Data: {{ $start }} s/d {{ $end }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Nama Sarpras</th>
                            <th>Lokasi</th>
                            <th>Tanggal Cek</th>
                            <th>Kondisi</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $index => $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $row->sarpras->nama_aset ?? 'Aset Dihapus' }}</strong><br>
                                <small class="text-muted">{{ $row->sarpras->kode_qr ?? '-' }}</small>
                            </td>
                            <td>{{ $row->sarpras->lokasi ?? '-' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y') }}
                            </td>
                            <td>
                                @if($row->keterangan_umum)
                                <span class="badge badge-warning text-dark">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Perlu Perbaikan
                                </span>
                                <br><small class="text-danger">"{{ Str::limit($row->keterangan_umum, 25) }}"</small>
                                @else
                                <span class="badge badge-success">
                                    <i class="fas fa-check mr-1"></i> Bagus
                                </span>
                                @endif
                            </td>
                            <td>{{ $row->pegawai->nama ?? 'Unknown' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3"></i><br>
                                Tidak ada data checklist dalam rentang waktu ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination (Jika pakai paginate di controller) --}}
            <div class="mt-3">
                {{-- $laporan->withQueryString()->links() --}}
            </div>
        </div>
    </div>

</div>

@endsection