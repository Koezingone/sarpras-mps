@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Data User</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning text-white">
            <h6 class="m-0 font-weight-bold">Edit Akun: {{ $user->nama }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('kelola-user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">NIP</label>
                        <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $user->nip) }}" required>
                        @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $user->nama) }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Role (Hak Akses)</label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                        <option value="">-- Pilih Role --</option>

                        <option value="Pegawai Lapangan" {{ (old('role', $user->role ?? '') == 'Pegawai Lapangan') ? 'selected' : '' }}>
                            Pegawai Lapangan (Operasional Aset)
                        </option>

                        <option value="Supervisor" {{ (old('role', $user->role ?? '') == 'Supervisor') ? 'selected' : '' }}>
                            Supervisor (Kelola Aset & Master Checklist)
                        </option>

                        <option value="Admin" {{ (old('role', $user->role ?? '') == 'Admin') ? 'selected' : '' }}>
                            Admin (Full Akses + Kelola User)
                        </option>
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="alert alert-info small">
                    <i class="fas fa-info-circle mr-1"></i> Kosongkan password jika tidak ingin menggantinya.
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Password Baru (Opsional)</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary px-4">Update Perubahan</button>
                <a href="{{ route('kelola-user.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection