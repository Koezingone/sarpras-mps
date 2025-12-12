@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Checklist Sarpras Bulanan</h1>
    <p class="mb-4">Daftar semua sarpras yang telah dicek dalam periode satu bulan terakhir.</p>

    {{-- CARD UNTUK FILTER --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Periode</h6>
        </div>
        <div class="card-body">
            {{-- Form Filter --}}
            <form class="form-inline" method="GET" action="{{ route('laporan.bulanan') }}">

                <label class="mr-2 font-weight-bold">Periode:</label>

                {{-- Select Bulan --}}
                <select name="bulan" class="form-control mr-2">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('bulan', date('m')) == $i ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                        @endfor
                </select>

                {{-- Select Tahun --}}
                <select name="tahun" class="form-control mr-3">
                    @for ($y = date('Y'); $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                    @endfor
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>

                {{-- Tombol Reset --}}
                <a href="{{ route('laporan.bulanan') }}" class="btn btn-secondary ml-2">Reset</a>
            </form>
        </div>
    </div>

    {{-- TOMBOL AKSI (Cetak / PDF) --}}
    <div class="row mb-3">
        <div class="col-12 text-right">
            {{-- Tombol PDF (Sesuai Controller) --}}
            <a href="{{ route('laporan.pdf', ['bulan' => request('bulan', date('m')), 'tahun' => request('tahun', date('Y'))]) }}" class="btn btn-danger shadow-sm">
                <i class="fas fa-file-pdf fa-sm text-white-50"></i> Download PDF
            </a>

            {{-- Tombol Print Browser --}}
            <button class="btn btn-secondary shadow-sm ml-2" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Print Halaman
            </button>
        </div>
    </div>

    {{-- CARD DATA LAPORAN --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            @php
            $bulanNama = DateTime::createFromFormat('!m', request('bulan', date('m')))->format('F');
            $tahunAngka = request('tahun', date('Y'));
            @endphp
            <h6 class="m-0 font-weight-bold text-primary">Data Checklist: {{ $bulanNama }} {{ $tahunAngka }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Nama Sarpras</th>
                            <th>Lokasi</th>
                            <th>Tanggal Cek</th>
                            <th>Kondisi</th>
                            <th>Petugas Cek</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- LOOPING DATA DARI CONTROLLER --}}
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
                                <br><small class="text-muted">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</small>
                            </td>
                            <td>
                                @if($row->keterangan_umum)
                                <span class="badge badge-danger">Ada Catatan</span>
                                <br><small class="text-danger font-italic">"{{ Str::limit($row->keterangan_umum, 20) }}"</small>
                                @else
                                <span class="badge badge-success">Bagus</span>
                                @endif
                            </td>
                            <td>{{ $row->pegawai->nama ?? 'Unknown' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-5">
                                <img src="{{ asset('img/undraw_posting_photo.svg') }}" width="100" class="mb-3" onerror="this.style.display='none'">
                                <p class="text-gray-500 mb-0">Tidak ada data checklist pada periode ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection