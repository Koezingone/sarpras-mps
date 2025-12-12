@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Sarpras Kondisi Bagus</h1>
    <p class="mb-4">Daftar sarpras yang teridentifikasi dalam kondisi **Bagus** (Tanpa catatan kerusakan) berdasarkan hasil checklist.</p>

    {{-- TOMBOL CETAK --}}
    <div class="row mb-3">
        <div class="col-12 text-right">
            {{-- Tombol Print Browser --}}
            <button class="btn btn-success shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">
                <i class="fas fa-check-circle mr-2"></i>
                Daftar Sarpras Kondisi Bagus (Total: {{ $laporan->count() }} Item)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Nama Sarpras</th>
                            <th>Lokasi</th>
                            <th>Tanggal Cek</th>
                            <th class="text-center">Status</th>
                            <th>Petugas Cek</th>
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
                                <br><small class="text-muted">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</small>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-success px-3 py-2">
                                    <i class="fas fa-check mr-1"></i> Bagus / Normal
                                </span>
                            </td>
                            <td>{{ $row->pegawai->nama ?? 'Unknown' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-5 text-muted">
                                <i class="fas fa-clipboard-list fa-3x mb-3"></i><br>
                                Belum ada data checklist dengan kondisi bagus.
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

@push('scripts')
<script>
    // Opsional: DataTables
    // $(document).ready(function() {
    //    $('#dataTable').DataTable();
    // });
</script>
@endpush