@extends('layouts.app')

@section('content')

@php
use App\Models\Sarpras;

// Ambil semua data dan kelompokkan berdasarkan tipe_sarpras
// Hasilnya: Collection [ 'Pompa' => [...], 'Tangki' => [...] ]
$groupedSarpras = Sarpras::orderBy('kode_qr', 'asc')
->get()
->groupBy('tipe_sarpras');

// Warna untuk variasi tampilan (Looping warna agar tidak bosan)
$colors = ['danger', 'warning', 'info', 'success', 'primary', 'secondary'];
@endphp

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary text-center">
                        <i class="fas fa-list-ul mr-2"></i> Pilih Aset Secara Manual
                    </h6>
                </div>
                <div class="card-body">

                    <div class="alert alert-warning shadow-sm mb-4 text-center">
                        <i class="fas fa-info-circle mr-1"></i>
                        Mode Manual: Silakan pilih jenis dan nomor aset di bawah ini jika Scan QR Code tidak berfungsi.
                    </div>

                    {{-- ACCORDION DINAMIS --}}
                    <div class="accordion" id="accordionSarpras">

                        @forelse($groupedSarpras as $tipe => $items)
                        @php
                        // Ambil warna berdasarkan urutan loop (agar bervariasi)
                        $color = $colors[$loop->index % count($colors)];

                        // Ikon berdasarkan tipe (Opsional, bisa ditambah)
                        $icon = 'fa-cube';
                        if($tipe == 'Pompa') $icon = 'fa-tint';
                        elseif($tipe == 'Tangki') $icon = 'fa-drum';
                        elseif($tipe == 'Meter') $icon = 'fa-tachometer-alt';
                        elseif($tipe == 'Genset') $icon = 'fa-bolt';
                        @endphp

                        <div class="card mb-2 border-left-{{ $color }}">
                            <div class="card-header bg-white" id="heading{{ $loop->index }}">
                                <h2 class="mb-0">
                                    <button class="btn btn-block text-left font-weight-bold text-{{ $color }} collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse{{ $loop->index }}" aria-expanded="false">
                                        <i class="fas {{ $icon }} mr-2"></i> {{ strtoupper($tipe) }} ({{ $items->count() }} Unit)
                                        <i class="fas fa-chevron-down float-right mt-1"></i>
                                    </button>
                                </h2>
                            </div>

                            <div id="collapse{{ $loop->index }}" class="collapse" aria-labelledby="heading{{ $loop->index }}" data-parent="#accordionSarpras">
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($items as $item)
                                        <div class="col-4 col-md-3 mb-2 px-1">
                                            <a href="{{ route('checklist.frequency', ['code' => $item->kode_qr]) }}"
                                                class="btn btn-outline-{{ $color }} btn-block btn-sm text-truncate"
                                                title="{{ $item->nama_aset }}">
                                                {{ $item->kode_qr }}
                                            </a>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        @empty
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">Belum ada data aset sarpras.</p>
                        </div>
                        @endforelse

                    </div>
                    {{-- End Accordion --}}

                    <hr class="mt-4">
                    <a href="{{ route('checklist.scan') }}" class="btn btn-sm btn-secondary mt-2">
                        <i class="fas fa-camera mr-1"></i> Kembali ke Kamera Scan
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection