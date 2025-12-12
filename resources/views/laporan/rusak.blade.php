@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Sarpras Rusak</h1>
    <p class="mb-4">Daftar sarpras yang teridentifikasi dalam kondisi rusak atau memiliki catatan khusus.</p>

    {{-- TOMBOL CETAK --}}
    <div class="row mb-3">
        <div class="col-12 text-right">
            {{-- Tombol PDF (Opsional) --}}
            {{-- <a href="#" class="btn btn-danger shadow-sm mr-2"><i class="fas fa-file-pdf"></i> PDF</a> --}}

            {{-- Tombol Print Browser --}}
            <button class="btn btn-secondary shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan Rusak
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Daftar Sarpras Rusak (Total: {{ $laporan->count() }} Item)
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
                            <th>Tanggal Cek Terakhir</th>
                            <th>Keterangan Kerusakan</th>
                            <th class="text-center">Foto Bukti</th>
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
                                <br><small class="text-muted">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</small>
                            </td>
                            <td class="text-danger font-weight-bold">
                                {{ $row->keterangan_umum ?? 'Tidak ada keterangan detail.' }}
                            </td>
                            <td class="text-center">
                                @if($row->foto_bukti)
                                <a href="{{ asset('storage/' . $row->foto_bukti) }}" target="_blank" class="btn btn-sm btn-info shadow-sm">
                                    <i class="fas fa-image"></i> Lihat
                                </a>
                                @else
                                <span class="text-muted small">- Tidak ada foto -</span>
                                @endif
                            </td>
                            <td>{{ $row->pegawai->nama ?? 'Unknown' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center p-5 text-muted">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i><br>
                                <h5>Tidak Ada Aset Rusak!</h5>
                                <p>Semua aset dalam kondisi baik atau belum ada laporan masuk.</p>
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
    // Opsional: Aktifkan DataTables jika ingin fitur search/sort di tabel ini
    // $(document).ready(function() {
    //    $('#dataTable').DataTable();
    // });
</script>
@endpush