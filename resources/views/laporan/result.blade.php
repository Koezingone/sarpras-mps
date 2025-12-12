@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
        <div>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary btn-sm shadow-sm mr-2">
                <i class="fas fa-arrow-left fa-sm"></i> Kembali
            </a>
            <button class="btn btn-primary btn-sm shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak PDF
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Hasil Pengecekan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Waktu & Petugas</th>
                            <th width="20%">Nama Aset</th>
                            <th width="30%">Detail Pengecekan</th>
                            <th width="15%">Catatan & Bukti</th>
                            {{-- KOLOM BARU --}}
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($checklists as $index => $row)
                        <tr>
                            <td class="text-center align-middle">{{ $index + 1 }}</td>

                            <td class="align-middle">
                                <span class="font-weight-bold">{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}</span><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</small><br>
                                <div class="mt-1 small">
                                    <i class="fas fa-user-circle"></i> {{ $row->pegawai->nama ?? 'Unknown' }}
                                </div>
                            </td>

                            <td class="align-middle">
                                <strong>{{ $row->sarpras->nama_aset ?? '-' }}</strong><br>
                                <span class="badge badge-light border">{{ $row->sarpras->kode_qr ?? '-' }}</span>
                            </td>

                            <td class="align-middle">
                                @if($row->details->count() > 0)
                                <ul class="list-unstyled mb-0 small">
                                    @foreach($row->details as $detail)
                                    <li class="border-bottom py-1 d-flex justify-content-between">
                                        <span>{{ $detail->item_name }}</span>
                                        @if($detail->status_code == 'Baik')
                                        <span class="badge badge-success">Baik</span>
                                        @elseif($detail->status_code == 'Rusak')
                                        <span class="badge badge-danger">Rusak</span>
                                        @else
                                        <span class="badge badge-secondary">{{ $detail->status_code }}</span>
                                        @endif
                                    </li>
                                    @endforeach
                                </ul>
                                @else
                                <span class="text-muted font-italic">- No Detail -</span>
                                @endif
                            </td>

                            <td class="align-middle text-center">
                                @if(!empty($row->keterangan_umum))
                                <div class="alert alert-warning p-1 mb-2 small text-left">
                                    {{ $row->keterangan_umum }}
                                </div>
                                @endif

                                @if($row->foto_bukti)
                                <a href="{{ asset('storage/'.$row->foto_bukti) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$row->foto_bukti) }}" width="60" height="60" class="img-thumbnail rounded" style="object-fit: cover;">
                                </a>
                                @endif
                            </td>

                            {{-- BAGIAN TOMBOL AKSI --}}
                            <td class="text-center align-middle">
                                @php
                                $userRole = auth()->user()->role;
                                @endphp

                                <div class="btn-group-vertical">

                                    {{-- 1. Tombol Edit (Semua Role Bisa: Admin, Supervisor, Pegawai) --}}
                                    <a href="{{ route('checklist.edit', $row->id) }}" class="btn btn-warning btn-sm mb-1" title="Edit Data">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    {{-- 2. Tombol Hapus (HANYA Admin & Supervisor) --}}
                                    @if(in_array($userRole, ['Admin', 'Supervisor']))
                                    <form action="{{ route('checklist.destroy', $row->id) }}" method="POST"
                                        onsubmit="return confirm('PERINGATAN!\n\nApakah Anda yakin ingin menghapus laporan ini beserta seluruh detail dan fotonya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Laporan">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-5">
                                <p class="text-muted mt-3">Tidak ada data checklist ditemukan.</p>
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