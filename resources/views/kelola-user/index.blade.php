@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Manajemen Pengguna</h1>

    {{-- ALERT SUKSES --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-left-success" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-left-danger" role="alert">
        <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pegawai Terdaftar</h6>
            <a href="{{ route('kelola-user.create') }}" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-user-plus fa-sm text-white-50 mr-2"></i> Tambah User Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%">NIP</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th width="15%" class="text-center">Role</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>

                            <td class="align-middle">
                                <span class="badge badge-light border px-2">{{ $user->nip }}</span>
                            </td>

                            <td class="align-middle font-weight-bold text-dark">{{ $user->nama }}</td>

                            <td class="align-middle">{{ $user->email }}</td>

                            <td class="align-middle text-center">
                                @if($user->role == 'Admin')
                                <span class="badge badge-danger px-2 py-1"><i class="fas fa-user-shield mr-1"></i> Admin</span>
                                @elseif($user->role == 'Supervisor')
                                <span class="badge badge-primary px-2 py-1"><i class="fas fa-user-tie mr-1"></i> Supervisor</span>
                                @else
                                <span class="badge badge-success px-2 py-1"><i class="fas fa-user mr-1"></i> Pegawai</span>
                                @endif
                            </td>

                            <td class="text-center align-middle">
                                <div class="btn-group">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('kelola-user.edit', $user->id) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- Tombol Hapus (Hanya muncul jika bukan diri sendiri) --}}
                                    @if(auth()->id() != $user->id)
                                    <form action="{{ route('kelola-user.destroy', $user->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('PERINGATAN!\n\nMenghapus user {{ $user->nama }} akan menghapus akses login mereka.\n\nLanjutkan?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus User">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @else
                                    {{-- Disabled Button untuk diri sendiri --}}
                                    <button class="btn btn-secondary btn-sm" disabled title="Anda tidak bisa menghapus diri sendiri">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection