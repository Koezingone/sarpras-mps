@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Master Data Checklist</h1>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row">

        {{-- CARD KIRI: FORM TAMBAH --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4 h-100">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-plus mr-1"></i> Tambah Item Baru</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('master-checklist.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label class="font-weight-bold">Tipe Sarpras</label>
                            {{-- Menggunakan Datalist dari variabel $allTypes --}}
                            <input type="text" list="tipe_list" name="tipe_sarpras" class="form-control" placeholder="Pilih atau ketik..." required autocomplete="off">
                            <datalist id="tipe_list">
                                @foreach($allTypes as $t)
                                <option value="{{ $t }}">
                                    @endforeach
                            </datalist>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Deskripsi Pengecekan</label>
                            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Contoh: Cek suhu bearing..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Frekuensi</label>
                            <select name="frekuensi" class="form-control" required>
                                <option value="Harian">Harian</option>
                                <option value="Mingguan">Mingguan</option>
                                <option value="Bulanan">Bulanan</option>
                            </select>
                        </div>

                        <hr>
                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input checkInputTrigger" id="createCheckInput" name="requires_input">
                            <label class="form-check-label font-weight-bold" for="createCheckInput">Butuh Input Angka?</label>
                        </div>

                        <div class="form-group unitGroup" style="display: none;">
                            <label>Satuan (Unit)</label>
                            <input type="text" name="unit" class="form-control" placeholder="Contoh: RPM, Volt">
                        </div>

                        <button type="submit" class="btn btn-success btn-block mt-3">
                            <i class="fas fa-save mr-1"></i> Simpan Baru
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- CARD KANAN: TABEL DATA --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Pertanyaan Checklist</h6>

                    {{-- Filter --}}
                    <form action="{{ route('master-checklist.index') }}" method="GET" class="form-inline">
                        <select name="tipe" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                            <option value="">-- Semua Tipe --</option>
                            @foreach($allTypes as $t)
                            <option value="{{ $t }}" {{ request('tipe') == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tipe</th>
                                    <th>Deskripsi</th>
                                    <th>Freq</th>
                                    <th>Input</th>
                                    <th class="text-center" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($definitions as $item)
                                <tr>
                                    <td class="font-weight-bold text-primary">{{ $item->tipe_sarpras }}</td>
                                    <td>{{ $item->deskripsi }}</td>
                                    <td>
                                        @if($item->frekuensi == 'Harian') <span class="badge badge-success">Harian</span>
                                        @elseif($item->frekuensi == 'Mingguan') <span class="badge badge-warning">Mingguan</span>
                                        @else <span class="badge badge-info">Bulanan</span>
                                        @endif
                                    </td>
                                    <td class="small">
                                        @if($item->requires_input)
                                        <span class="text-dark font-weight-bold">{{ $item->unit ?? 'Angka' }}</span>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            {{-- TOMBOL EDIT --}}
                                            {{-- Kita simpan data di atribut data-* agar bisa diambil JS --}}
                                            <button type="button"
                                                class="btn btn-warning btn-sm btn-edit"
                                                data-id="{{ $item->id }}"
                                                data-tipe="{{ $item->tipe_sarpras }}"
                                                data-deskripsi="{{ $item->deskripsi }}"
                                                data-frekuensi="{{ $item->frekuensi }}"
                                                data-input="{{ $item->requires_input }}"
                                                data-unit="{{ $item->unit }}">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            {{-- TOMBOL HAPUS --}}
                                            <form action="{{ route('master-checklist.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">Data tidak ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ====================================================== --}}
{{-- MODAL EDIT (Pop-up Form)                               --}}
{{-- ====================================================== --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i>Edit Item Checklist</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            {{-- Form Update (Action URL akan diubah via JS) --}}
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="form-group">
                        <label class="font-weight-bold">Tipe Sarpras</label>
                        {{-- Datalist yang sama --}}
                        <input type="text" list="tipe_list" name="tipe_sarpras" id="edit_tipe" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Pengecekan</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="2" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Frekuensi</label>
                        <select name="frekuensi" id="edit_frekuensi" class="form-control" required>
                            <option value="Harian">Harian</option>
                            <option value="Mingguan">Mingguan</option>
                            <option value="Bulanan">Bulanan</option>
                        </select>
                    </div>

                    <hr>
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input checkInputTrigger" id="edit_checkInput" name="requires_input">
                        <label class="form-check-label font-weight-bold" for="edit_checkInput">Butuh Input Angka?</label>
                    </div>

                    <div class="form-group unitGroup" id="edit_unitGroup" style="display: none;">
                        <label>Satuan (Unit)</label>
                        <input type="text" name="unit" id="edit_unit" class="form-control">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {

        // 1. Logic Show/Hide Input Unit (Untuk Form Tambah & Edit)
        // Kita pakai class 'checkInputTrigger' agar script ini jalan untuk kedua form
        const triggers = document.querySelectorAll('.checkInputTrigger');

        triggers.forEach(el => {
            el.addEventListener('change', function() {
                // Cari elemen unitGroup terdekat (sibling/parent) atau spesifik by ID
                // Karena ID berbeda (create vs edit), kita check ID-nya
                let targetId = (this.id === 'createCheckInput') ? 'unitGroup' : 'edit_unitGroup';
                let targetDiv = document.getElementById(targetId);

                if (this.checked) {
                    targetDiv.style.display = 'block';
                } else {
                    targetDiv.style.display = 'none';
                }
            });
        });

        // 2. Logic Tombol Edit (Isi Modal)
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                // Ambil data dari atribut tombol
                let id = this.getAttribute('data-id');
                let tipe = this.getAttribute('data-tipe');
                let deskripsi = this.getAttribute('data-deskripsi');
                let frekuensi = this.getAttribute('data-frekuensi');
                let input = this.getAttribute('data-input'); // "1" atau ""
                let unit = this.getAttribute('data-unit');

                // Isi Form Modal
                document.getElementById('edit_tipe').value = tipe;
                document.getElementById('edit_deskripsi').value = deskripsi;
                document.getElementById('edit_frekuensi').value = frekuensi;

                // Handle Checkbox & Unit
                let checkbox = document.getElementById('edit_checkInput');
                let unitGroup = document.getElementById('edit_unitGroup');
                let unitInput = document.getElementById('edit_unit');

                if (input == "1") {
                    checkbox.checked = true;
                    unitGroup.style.display = 'block';
                    unitInput.value = unit;
                } else {
                    checkbox.checked = false;
                    unitGroup.style.display = 'none';
                    unitInput.value = '';
                }

                // Update URL Action Form (PENTING!)
                // Mengubah /master-checklist menjadi /master-checklist/{id}
                let form = document.getElementById('editForm');
                form.action = "{{ route('master-checklist.index') }}/" + id;

                // Tampilkan Modal
                $('#editModal').modal('show');
            });
        });

    });
</script>
@endpush

@endsection