@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            @php
            // ==========================================
            // 1. INIT DATA
            // ==========================================
            $sarprasType = $item->tipe_sarpras;
            $assetName = $item->nama_aset . " (" . $item->lokasi . ")";
            $jenisCek = request()->get('jenis_cek', 'Harian');
            $todayDate = date('d F Y');

            // Opsi Kondisi (Bisa diubah jika ingin menambah opsi lain)
            $options = ['Baik', 'Cukup', 'Kurang', 'Tidak Ada'];

            $formTitle = "Form Checklist " . $sarprasType . " (" . $jenisCek . ")";
            @endphp

            {{-- HEADER HALAMAN --}}
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{ $formTitle }}</h1>
                <a href="{{ route('checklist.frequency', ['code' => $item->kode_qr]) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                    <i class="fas fa-arrow-left fa-sm text-white-50"></i> Ganti Frekuensi
                </a>
            </div>

            {{-- INFO ASET --}}
            <div class="alert alert-info border-left-info shadow-sm">
                <div class="row">
                    <div class="col-md-8">
                        <p class="mb-0 font-weight-bold">Info Aset:</p>
                        <h4 class="mb-0">{{ $assetName }}</h4>
                        <small class="text-muted">Kode: {{ $item->kode_qr }}</small>
                    </div>
                    <div class="col-md-4 text-md-right">
                        <small class="text-muted d-block">Tanggal: <strong>{{ $todayDate }}</strong></small>
                        <span class="badge badge-primary">{{ $jenisCek }}</span>
                    </div>
                </div>
            </div>

            {{-- FORM CHECKLIST --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Item Pengecekan</h6>
                </div>
                <div class="card-body">

                    <form action="{{ route('checklist.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="sarpras_id" value="{{ $item->id }}">
                        <input type="hidden" name="jenis_cek" value="{{ $jenisCek }}">

                        {{-- CEK APAKAH ADA PERTANYAAN DARI DATABASE --}}
                        @if($checklistDefinitions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 50%;">Deskripsi Pengecekan</th>
                                        <th class="text-center">Kondisi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- LOOPING DATA DARI DATABASE (ChecklistDefinition) --}}
                                    @foreach ($checklistDefinitions as $index => $def)
                                    <tr>
                                        <td class="align-middle">
                                            {{-- TEXT PERTANYAAN --}}
                                            <div class="font-weight-bold text-dark">
                                                {{ $index + 1 }}. {{ $def->deskripsi }}
                                                {{-- Badge Frekuensi untuk info tambahan --}}
                                                <span class="badge badge-secondary ml-2">{{ $def->frekuensi }}</span>
                                            </div>

                                            <input type="hidden" name="items[{{ $index }}][name]" value="{{ $def->deskripsi }}">

                                            {{-- INPUT TAMBAHAN JIKA ADA (RPM/VOLT/PERSEN) --}}
                                            @if($def->requires_input)
                                            <div class="mt-2" style="max-width: 250px;">
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-primary text-white">Hasil Ukur:</span>
                                                    </div>
                                                    <input type="number" step="0.01"
                                                        name="items[{{ $index }}][value_data]"
                                                        class="form-control"
                                                        placeholder="0">
                                                    @if($def->unit)
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">{{ $def->unit }}</span>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex justify-content-center flex-wrap">
                                                @foreach ($options as $optValue)
                                                <div class="custom-control custom-radio mx-2">
                                                    <input type="radio"
                                                        id="opt_{{ $index }}_{{ $optValue }}"
                                                        name="items[{{ $index }}][status]"
                                                        value="{{ $optValue }}"
                                                        class="custom-control-input"
                                                        required>
                                                    <label class="custom-control-label" for="opt_{{ $index }}_{{ $optValue }}">
                                                        {{ $optValue }}
                                                    </label>
                                                </div>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        {{-- ALERT JIKA TIDAK ADA PERTANYAAN DI DATABASE --}}
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> Belum ada item pemeriksaan untuk tipe <strong>{{ $sarprasType }}</strong> ({{ $jenisCek }}).
                            <br>Silakan tambahkan data di menu Master Checklist.
                        </div>
                        @endif

                        <hr class="mt-4 mb-4">

                        <div class="form-group">
                            <label for="keterangan" class="font-weight-bold">Catatan Tambahan (Opsional):</label>
                            <textarea class="form-control" name="keterangan_umum" rows="3" placeholder="Catat jika ada temuan kerusakan atau hal lain..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="foto" class="font-weight-bold text-danger">Foto Bukti Kegiatan (Wajib):</label>
                            <div class="custom-file">
                                <input type="file" class="form-control-file border p-1" name="foto_bukti" accept="image/*" capture="environment" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg btn-block mt-4 shadow">
                            <i class="fas fa-save mr-2"></i> Simpan Laporan
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection