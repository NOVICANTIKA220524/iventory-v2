@extends('petugas.layout.app')

@section('title', 'Profil Saya - Petugas')

@section('konten')
<div class="container-fluid p-0">
    @if(session('success'))
        <div class="alert alert-success fw-bold border-0 shadow-sm mb-3">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center">
                <div class="mb-3">
                    @if($petugas->foto)
                        <img src="{{ asset('img/petugas/' . $petugas->foto) }}" class="rounded-circle shadow" width="150" height="150" style="object-fit: cover; border: 4px solid #2ecc71;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($petugas->nama) }}&background=2ecc71&color=fff&size=150" class="rounded-circle shadow">
                    @endif
                </div>
                <h5 class="fw-bold text-secondary mb-1">{{ $petugas->nama }}</h5>
                <small class="text-muted d-block mb-3">ID Petugas: {{ $petugas->id_petugas }}</small>
                <span class="badge bg-success px-3 py-2 rounded-pill">As a: PETUGAS</span>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-bold text-secondary mb-4"><i class="fas fa-user-edit me-2 text-success"></i>Pengaturan Akun</h4>
                
                <form action="{{ route('petugas.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" class="form-control bg-light" value="{{ $petugas->username }}" readonly>
                        <small class="text-muted">Username tidak dapat diubah.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ $petugas->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Telepon / WA</label>
                        <input type="text" name="telepon" class="form-control" value="{{ $petugas->telepon }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Ganti Foto Profil</label>
                        <input type="file" name="foto" class="form-control">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-success fw-bold px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection