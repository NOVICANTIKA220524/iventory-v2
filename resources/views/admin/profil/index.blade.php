@extends('admin.layout.app')

@section('title', 'Profil Admin - Gudang System')

@section('konten')
<div class="container-fluid p-0">
    
    @if(session('success'))
        <div class="alert alert-success fw-bold border-0 shadow-sm mb-3">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger fw-bold border-0 shadow-sm mb-3">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm text-center p-4 bg-white rounded-3">
                <div class="mb-3">
                    @if($admin->foto)
                        <img src="{{ asset('img/' . $admin->foto) }}" class="rounded-circle img-thumbnail shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->nama) }}&background=0D6EFD&color=fff&size=150" class="rounded-circle img-thumbnail shadow-sm">
                    @endif
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $admin->nama }}</h5>
                <span class="badge bg-primary px-3 py-2 rounded-pill small">Administrator</span>
                <hr class="text-muted my-3">
                <p class="text-muted small mb-0">Username Akun: <span class="fw-bold text-dark">{{ $admin->username }}</span></p>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
                <h4 class="fw-bold text-dark mb-4"><i class="fas fa-user-cog me-2 text-primary"></i>Pengaturan Akun Admin</h4>
                
                <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap Admin <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ $admin->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" value="{{ $admin->username }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Telepon / HP <span class="text-danger">*</span></label>
                        <input type="text" name="telepon" class="form-control" value="{{ $admin->telepon }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Ganti Foto Profil (Format: JPG/PNG, Max 2MB)</label>
                        <input type="file" name="foto" class="form-control">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection