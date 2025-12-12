@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Laporan Checklist</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-warning text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-edit"></i> Form Koreksi Data</h6>
                </div>
                <div class="card-body">

                    {{-- Info Aset --}}
                    <div class="alert alert-secondary">
                        <strong>Aset:</strong> {{ $checklist->sarpras->nama_aset }} <br>
                        <strong>Tanggal Cek:</strong> {{ $checklist->created_at->format('d M Y H:i') }} <br>
                        <strong>Petugas:</strong> {{ $checklist->pegawai->nama ?? '-' }}
                    </div>

                    <form action="{{ route('checklist.update', $checklist->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <h6 class="font-weight-bold text-primary mt-4">Detail Pengecekan:</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Item Pengecekan</th>
                                        <th width="30%" class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($checklist->details as $detail)
                                    <tr>
                                        <td class="align-middle">{{ $detail->item_name }}</td>
                                        <td>
                                            <select name="details[{{ $detail->id }}][status]" class="form-control">
                                                @foreach($options as $opt)
                                                <option value="{{ $opt }}" {{ $detail->status_code == $opt ? 'selected' : '' }}>
                                                    {{ $opt }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group mt-3">
                            <label class="font-weight-bold">Catatan Umum:</label>
                            <textarea name="keterangan_umum" class="form-control" rows="3">{{ $checklist->keterangan_umum }}</textarea>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label class="font-weight-bold">Foto Bukti Saat Ini:</label><br>
                                @if($checklist->foto_bukti)
                                <img src="{{ asset('storage/'.$checklist->foto_bukti) }}" class="img-thumbnail" style="max-height: 200px">
                                @else
                                <span class="text-muted">Tidak ada foto.</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="font-weight-bold">Ganti Foto (Opsional):</label>
                                <input type="file" name="foto_bukti" class="form-control-file border p-1" accept="image/*">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                            </div>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-warning btn-block font-weight-bold">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-block">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection