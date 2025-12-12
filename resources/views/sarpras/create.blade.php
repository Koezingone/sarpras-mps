@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Aset Baru</h1>
    </div>

    <form action="{{ route('sarpras.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">

            {{-- KIRI: FORM INPUT --}}
            <div class="col-lg-4 mb-4">
                <div class="card shadow mb-4 h-100">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">1. Detail Aset</h6>
                    </div>
                    <div class="card-body">

                        {{-- Kode QR --}}
                        <div class="form-group">
                            <label class="font-weight-bold">Kode Aset / QR Code <span class="text-danger">*</span></label>
                            <input type="text" name="kode_qr" class="form-control" placeholder="Contoh: POMPA-01" required>
                        </div>

                        {{-- Nama Aset --}}
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Aset <span class="text-danger">*</span></label>
                            <input type="text" name="nama_aset" class="form-control" placeholder="Contoh: Pompa Hydrant A" required>
                        </div>

                        {{-- Tipe Sarpras (FLEXIBLE INPUT) --}}
                        <div class="form-group">
                            <label class="font-weight-bold">Tipe Sarpras <span class="text-danger">*</span></label>

                            {{-- Input Text dengan Datalist agar bisa pilih ATAU ketik baru --}}
                            <input type="text" list="tipe_list" name="tipe_sarpras" class="form-control"
                                placeholder="Pilih atau ketik tipe baru..." autocomplete="off" required>

                            <datalist id="tipe_list">
                                <option value="Pompa">
                                <option value="Tangki Timbun">
                                <option value="Meter Arus">
                                <option value="Genset">
                                    {{-- Tambahan opsi umum lain --}}
                                <option value="APAR">
                                <option value="Hydrant">
                                <option value="Valve">
                            </datalist>

                            <small class="text-muted">Bisa pilih dari daftar atau ketik manual jika tipe baru.</small>
                        </div>

                        {{-- Lokasi Teks --}}
                        <div class="form-group">
                            <label class="font-weight-bold">Lokasi (Nama Area) <span class="text-danger">*</span></label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Area Tangki Timbun" required>
                        </div>

                        {{-- Hidden Input Koordinat --}}
                        <input type="hidden" id="koordinat_x" name="koordinat_x" value="0">
                        <input type="hidden" id="koordinat_y" name="koordinat_y" value="0">

                        <hr>
                        <button type="submit" class="btn btn-success btn-block btn-lg">
                            <i class="fas fa-save mr-2"></i> Simpan Aset
                        </button>
                    </div>
                </div>
            </div>

            {{-- KANAN: PETA INTERAKTIF --}}
            <div class="col-lg-8 mb-4">
                <div class="card shadow mb-4 h-100">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                        <h6 class="m-0 font-weight-bold text-primary">2. Titik Lokasi Peta</h6>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="resetMap()">
                            <i class="fas fa-sync-alt"></i> Reset Posisi
                        </button>
                    </div>
                    <div class="card-body p-0">

                        {{-- INFO BAR --}}
                        <div class="bg-light p-2 border-bottom text-center small">
                            <span id="instructionText" class="text-muted"><i class="fas fa-hand-pointer"></i> Klik pada peta untuk menandai lokasi. Scroll untuk Zoom.</span>
                            <span id="coordinateDisplay" class="font-weight-bold text-primary ml-3" style="display:none">
                                Posisi: X: 0%, Y: 0%
                            </span>
                        </div>

                        {{-- WRAPPER UTAMA (Clipping Area) --}}
                        <div id="mapWrapper" class="map-wrapper">

                            {{-- CONTAINER YANG BERGERAK (Zoom/Pan target) --}}
                            <div id="mapContent" class="map-content">

                                {{-- GAMBAR PETA --}}
                                <img id="mapImage" src="{{ asset('images/map.png') }}" alt="Denah Lokasi">

                                {{-- PIN MARKER (Sekarang di dalam container, jadi ikut bergerak) --}}
                                <div id="pinMarker" class="pin-marker">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    .map-wrapper {
        width: 100%;
        height: 500px;
        /* Tinggi peta */
        overflow: hidden;
        /* Sembunyikan gambar yg keluar batas */
        position: relative;
        background-color: #e9ecef;
        cursor: crosshair;
        border-bottom-left-radius: 0.35rem;
        border-bottom-right-radius: 0.35rem;
    }

    /* Container dalam yang akan di-transform (scale/translate) */
    .map-content {
        position: absolute;
        top: 0;
        left: 0;
        transform-origin: 0 0;
        /* Transform dari pojok kiri atas */
        transition: transform 0.1s ease-out;
        /* Animasi halus */
    }

    #mapImage {
        display: block;
        max-width: none;
        /* Biarkan gambar sesuai ukuran aslinya/diatur JS */
    }

    .pin-marker {
        position: absolute;
        width: 40px;
        height: 40px;
        font-size: 40px;
        color: #e74a3b;
        /* Warna Merah */
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);

        /* Centering Pin: Ujung bawah pin ada di titik koordinat */
        transform: translate(-50%, -90%);
        pointer-events: none;
        /* Agar klik tembus ke gambar */
        display: none;
        /* Sembunyi default */
        z-index: 10;
    }
</style>
@endpush

@push('scripts')
<script>
    let scale = 1;
    let panning = false;
    let pointX = 0;
    let pointY = 0;
    let startX = 0;
    let startY = 0;

    const mapWrapper = document.getElementById('mapWrapper');
    const mapContent = document.getElementById('mapContent');
    const mapImage = document.getElementById('mapImage');
    const pinMarker = document.getElementById('pinMarker');

    // Inputs
    const inputX = document.getElementById('koordinat_x');
    const inputY = document.getElementById('koordinat_y');
    const coordDisplay = document.getElementById('coordinateDisplay');
    const instructionText = document.getElementById('instructionText');

    // 1. FIT IMAGE TO CONTAINER ON LOAD
    mapImage.onload = function() {
        // Sesuaikan lebar gambar dengan wrapper saat awal
        // const ratio = mapWrapper.clientWidth / mapImage.naturalWidth;
        // scale = ratio < 1 ? ratio : 1; 
        // Atau biarkan scale 1 tapi set width CSS. 
        // Cara paling aman: set width gambar 100% dari wrapper secara visual awal
        mapImage.style.width = mapWrapper.clientWidth + "px";
        setTransform();
    }

    // 2. ZOOM LOGIC (Mouse Wheel)
    mapWrapper.onwheel = function(e) {
        e.preventDefault();
        const xs = (e.clientX - pointX) / scale;
        const ys = (e.clientY - pointY) / scale;
        const delta = (e.wheelDelta ? e.wheelDelta : -e.deltaY);

        (delta > 0) ? (scale *= 1.1) : (scale /= 1.1);

        // Batasi Zoom
        if (scale < 0.5) scale = 0.5;
        if (scale > 5) scale = 5;

        setTransform();
    }

    // 3. PANNING / DRAG LOGIC
    mapWrapper.onmousedown = function(e) {
        // Cek apakah user mau nge-klik (cepat) atau drag (tahan)
        // Kita anggap drag
        e.preventDefault();
        startX = e.clientX - pointX;
        startY = e.clientY - pointY;
        panning = true;
        mapWrapper.style.cursor = "grabbing";
    }

    mapWrapper.onmouseup = function(e) {
        panning = false;
        mapWrapper.style.cursor = "crosshair";
    }

    mapWrapper.onmousemove = function(e) {
        e.preventDefault();
        if (!panning) return;
        pointX = e.clientX - startX;
        pointY = e.clientY - startY;
        setTransform();
    }

    // 4. CLICK LOGIC (MENANDAI LOKASI)
    // Masalah: 'click' event bentrok dengan 'drag'.
    // Solusi: Gunakan event listener khusus klik yang cek pergerakan
    let isDragging = false;
    mapWrapper.addEventListener('mousedown', () => {
        isDragging = false;
    });
    mapWrapper.addEventListener('mousemove', () => {
        isDragging = true;
    });

    mapWrapper.addEventListener('click', function(e) {
        if (isDragging) return; // Kalau hasil drag, jangan taro pin

        // Hitung posisi klik relatif terhadap ELEMENT GAMBAR (bukan layar)
        const rect = mapContent.getBoundingClientRect();

        // Posisi kursor relatif terhadap pojok kiri atas mapContent
        const xRel = e.clientX - rect.left;
        const yRel = e.clientY - rect.top;

        // Hitung Persentase (Agar responsif)
        // Karena rect.width sudah termasuk scale, perhitungannya aman
        const xPercent = (xRel / rect.width) * 100;
        const yPercent = (yRel / rect.height) * 100;

        // Validasi batas
        if (xPercent >= 0 && xPercent <= 100 && yPercent >= 0 && yPercent <= 100) {
            placePin(xPercent, yPercent);
        }
    });

    function setTransform() {
        mapContent.style.transform = "translate(" + pointX + "px, " + pointY + "px) scale(" + scale + ")";
    }

    function placePin(x, y) {
        // Simpan Data
        inputX.value = x.toFixed(2);
        inputY.value = y.toFixed(2);

        // Tampilkan Visual
        pinMarker.style.left = x + "%";
        pinMarker.style.top = y + "%";
        pinMarker.style.display = "block";

        // Update UI Info
        instructionText.style.display = "none";
        coordDisplay.style.display = "inline";
        coordDisplay.innerHTML = `Posisi: X: ${x.toFixed(2)}%, Y: ${y.toFixed(2)}%`;
    }

    // Global Reset Function
    window.resetMap = function() {
        scale = 1;
        pointX = 0;
        pointY = 0;
        mapImage.style.width = mapWrapper.clientWidth + "px"; // Reset width
        setTransform();

        // Opsional: Hapus pin jika mau
        // pinMarker.style.display = 'none';
        // inputX.value = 0; inputY.value = 0;
    }
</script>
@endpush