@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data Aset</h1>
    </div>

    <form action="{{ route('sarpras.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            {{-- KIRI: FORM EDIT --}}
            <div class="col-lg-4 mb-4">
                <div class="card shadow mb-4 h-100">
                    <div class="card-header py-3 bg-warning text-white">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-1"></i> Form Edit Aset</h6>
                    </div>
                    <div class="card-body">

                        {{-- Kode QR (Readonly) --}}
                        <div class="form-group">
                            <label class="font-weight-bold">Kode Aset / QR Code</label>
                            <input type="text" name="kode_qr" class="form-control bg-light"
                                value="{{ old('kode_qr', $item->kode_qr) }}" readonly>
                            <small class="text-muted">Kode aset tidak dapat diubah.</small>
                        </div>

                        {{-- Nama Aset --}}
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Aset <span class="text-danger">*</span></label>
                            <input type="text" name="nama_aset" class="form-control"
                                value="{{ old('nama_aset', $item->nama_aset) }}" required>
                        </div>

                        {{-- Tipe Sarpras (FLEXIBLE INPUT) --}}
                        <div class="form-group">
                            <label class="font-weight-bold">Tipe Sarpras <span class="text-danger">*</span></label>

                            {{-- Input Text dengan Datalist --}}
                            <input type="text"
                                list="tipe_list"
                                name="tipe_sarpras"
                                class="form-control"
                                value="{{ old('tipe_sarpras', $item->tipe_sarpras) }}"
                                placeholder="Pilih atau ketik tipe baru..."
                                autocomplete="off"
                                required>

                            <datalist id="tipe_list">
                                <option value="Pompa">
                                <option value="Tangki Timbun">
                                <option value="Meter Arus">
                                <option value="Genset">
                                <option value="APAR">
                                <option value="Hydrant">
                                <option value="Valve">
                            </datalist>

                            <small class="text-muted">Edit teks langsung jika ingin mengubah tipe secara manual.</small>
                        </div>

                        {{-- Lokasi Teks --}}
                        <div class="form-group">
                            <label class="font-weight-bold">Lokasi (Nama Area) <span class="text-danger">*</span></label>
                            <input type="text" name="lokasi" class="form-control"
                                value="{{ old('lokasi', $item->lokasi) }}" required>
                        </div>

                        {{-- Hidden Input Koordinat --}}
                        <input type="hidden" id="koordinat_x" name="koordinat_x" value="{{ old('koordinat_x', $item->koordinat_x) }}">
                        <input type="hidden" id="koordinat_y" name="koordinat_y" value="{{ old('koordinat_y', $item->koordinat_y) }}">

                        <hr>
                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <i class="fas fa-save mr-2"></i> Update Data
                        </button>
                        <a href="{{ route('sarpras.index') }}" class="btn btn-secondary btn-block">Batal</a>
                    </div>
                </div>
            </div>

            {{-- KANAN: PETA INTERAKTIF --}}
            <div class="col-lg-8 mb-4">
                <div class="card shadow mb-4 h-100">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                        <h6 class="m-0 font-weight-bold text-primary">Lokasi Peta Saat Ini</h6>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="resetMap()">
                            <i class="fas fa-sync-alt"></i> Reset View
                        </button>
                    </div>
                    <div class="card-body p-0">

                        {{-- INFO BAR --}}
                        <div class="bg-light p-2 border-bottom text-center small">
                            <span id="instructionText" class="text-muted"><i class="fas fa-hand-pointer"></i> Klik lokasi baru untuk memindahkan Pin. Scroll untuk Zoom.</span>
                            <span id="coordinateDisplay" class="font-weight-bold text-primary ml-3" style="display:none">
                                Posisi: X: 0%, Y: 0%
                            </span>
                        </div>

                        {{-- WRAPPER UTAMA --}}
                        <div id="mapWrapper" class="map-wrapper">

                            {{-- CONTAINER BERGERAK --}}
                            <div id="mapContent" class="map-content">

                                {{-- GAMBAR PETA --}}
                                <img id="mapImage" src="{{ asset('images/map.png') }}" alt="Denah Lokasi">

                                {{-- PIN MARKER --}}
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
        overflow: hidden;
        position: relative;
        background-color: #e9ecef;
        cursor: crosshair;
        border-bottom-left-radius: 0.35rem;
        border-bottom-right-radius: 0.35rem;
    }

    .map-content {
        position: absolute;
        top: 0;
        left: 0;
        transform-origin: 0 0;
        transition: transform 0.1s ease-out;
    }

    #mapImage {
        display: block;
        max-width: none;
    }

    .pin-marker {
        position: absolute;
        width: 40px;
        height: 40px;
        font-size: 40px;
        color: #e74a3b;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        transform: translate(-50%, -90%);
        pointer-events: none;
        display: none;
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

    const inputX = document.getElementById('koordinat_x');
    const inputY = document.getElementById('koordinat_y');
    const coordDisplay = document.getElementById('coordinateDisplay');

    function initMap() {
        mapImage.style.width = mapWrapper.clientWidth + "px";
        setTransform();

        let savedX = parseFloat("{{ $item->koordinat_x ?? 0 }}");
        let savedY = parseFloat("{{ $item->koordinat_y ?? 0 }}");

        if (savedX > 0 || savedY > 0) {
            placePin(savedX, savedY);
        }
    }

    if (mapImage.complete) {
        initMap();
    } else {
        mapImage.onload = initMap;
    }

    mapWrapper.onwheel = function(e) {
        e.preventDefault();
        const delta = (e.wheelDelta ? e.wheelDelta : -e.deltaY);
        (delta > 0) ? (scale *= 1.1) : (scale /= 1.1);
        if (scale < 0.5) scale = 0.5;
        if (scale > 5) scale = 5;
        setTransform();
    }

    mapWrapper.onmousedown = function(e) {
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

    let isDragging = false;
    mapWrapper.addEventListener('mousedown', () => {
        isDragging = false;
    });
    mapWrapper.addEventListener('mousemove', () => {
        isDragging = true;
    });

    mapWrapper.addEventListener('click', function(e) {
        if (isDragging) return;

        const rect = mapContent.getBoundingClientRect();
        const xRel = e.clientX - rect.left;
        const yRel = e.clientY - rect.top;

        const xPercent = (xRel / rect.width) * 100;
        const yPercent = (yRel / rect.height) * 100;

        if (xPercent >= 0 && xPercent <= 100 && yPercent >= 0 && yPercent <= 100) {
            placePin(xPercent, yPercent);
        }
    });

    function setTransform() {
        mapContent.style.transform = "translate(" + pointX + "px, " + pointY + "px) scale(" + scale + ")";
    }

    function placePin(x, y) {
        inputX.value = x.toFixed(2);
        inputY.value = y.toFixed(2);

        pinMarker.style.left = x + "%";
        pinMarker.style.top = y + "%";
        pinMarker.style.display = "block";

        coordDisplay.style.display = "inline";
        coordDisplay.innerHTML = `Posisi: X: ${x.toFixed(2)}%, Y: ${y.toFixed(2)}%`;
    }

    window.resetMap = function() {
        scale = 1;
        pointX = 0;
        pointY = 0;
        mapImage.style.width = mapWrapper.clientWidth + "px";
        setTransform();
    }
</script>
@endpush