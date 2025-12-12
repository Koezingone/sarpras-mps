@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        {{--
            UPDATE 1: Perlebar kolom 
            col-md-10: Agar di tablet lebih lebar
            col-lg-8: Agar di laptop tidak terlalu kecil
        --}}
        <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary text-center">
                        <i class="fas fa-qrcode mr-2"></i> Scan QR Code Sarpras
                    </h6>
                </div>
                <div class="card-body text-center">

                    {{--
                        UPDATE 2: Hapus width="600px". 
                        Gunakan style width: 100% agar mengikuti lebar HP/Tab 
                    --}}
                    <div id="reader" style="width: 100%;" class="border rounded mb-3"></div>

                    <p class="text-muted small">
                        Arahkan kamera ke QR Code Barang.<br>
                        Pastikan cahaya cukup terang.
                    </p>

                    <hr>
                    <p class="mb-2 font-weight-bold">Kamera bermasalah?</p>
                    <a href="{{ route('checklist.menu') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-list mr-2"></i> Pilih Manual Lewat Menu
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Khusus Halaman Ini --}}
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Hentikan scan agar tidak redirect berkali-kali
        html5QrcodeScanner.clear();

        // Tampilkan pesan loading
        document.getElementById('reader').innerHTML =
            '<div class="alert alert-success mt-3">QR Code Terbaca! Mengalihkan...</div>';

        // Redirect
        let url = "{{ route('checklist.frequency') }}" + "?code=" + encodeURIComponent(decodedText);
        window.location.href = url;
    }

    function onScanFailure(error) {
        // Biarkan kosong
    }

    // UPDATE 3: Konfigurasi Responsif
    let config = {
        fps: 10,
        // Hapus aspectRatio statis agar kamera mengisi area penuh
        // aspectRatio: 1.0, 

        // Buat kotak scan dinamis (70% dari lebar layar HP/Tab)
        qrbox: function(viewfinderWidth, viewfinderHeight) {
            let minEdgePercentage = 0.7; // 70%
            let minEdgeSize = Math.min(viewfinderWidth, viewfinderHeight);
            let qrboxSize = Math.floor(minEdgeSize * minEdgePercentage);
            return {
                width: qrboxSize,
                height: qrboxSize
            };
        }
    };

    let html5QrcodeScanner = new Html5QrcodeScanner("reader", config, /* verbose= */ false);
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>

{{-- Tambahan CSS agar video kamera fit di dalam container --}}
@push('styles')
<style>
    /* Memastikan video kamera tidak melebihi batas container */
    #reader video {
        width: 100% !important;
        height: auto !important;
        border-radius: 5px;
        object-fit: cover;
    }

    /* Sembunyikan link 'HTML5-QRCode' bawaan library agar bersih */
    #reader__dashboard_section_csr span {
        display: none !important;
    }
</style>
@endpush

@endsection