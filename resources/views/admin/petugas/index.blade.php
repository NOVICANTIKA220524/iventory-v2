@extends('admin.layout.app')

@section('title', 'Data Petugas - Admin System')

@section('konten')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show fw-bold shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow border-0 p-4 rounded-3 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0"><i class="fas fa-users me-2 text-info"></i>Data Akun Petugas</h3>
        <button type="button" class="btn btn-info text-white fw-bold btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPetugas">
            <i class="fas fa-plus me-2"></i>Tambah Petugas
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle m-0">
            <thead class="table-dark text-center">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username Akun</th>
                    <th>No. Telepon</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data_petugas as $key => $p)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td class="fw-bold">{{ $p->nama }}</td>
                    <td><span class="badge bg-secondary">{{ $p->username }}</span></td>
                    <td>{{ $p->telepon ?? '-' }}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning text-white fw-bold me-1" data-bs-toggle="modal" data-bs-target="#modalEditPetugas{{ $p->id_petugas }}">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <form action="{{ route('admin.petugas.destroy', $p->id_petugas) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus petugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger fw-bold">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="modalEditPetugas{{ $p->id_petugas }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-warning text-white">
                                <h5 class="modal-title fw-bold"><i class="fas fa-user-edit me-2"></i>Edit Akun Petugas</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('admin.petugas.update', $p->id_petugas) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body text-start">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" value="{{ $p->nama }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Username</label>
                                        <input type="text" name="username" class="form-control" value="{{ $p->username }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">No. Telepon</label>
                                        <input type="text" name="telepon" class="form-control" value="{{ $p->telepon }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Password Baru</label>
                                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">
                                        <small class="text-muted mt-1 d-block">Isi baris ini hanya jika petugas ingin mengganti password lamanya.</small>
                                    </div>
                                </div>
                                <div class="modal-footer bg-light">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning btn-sm text-white fw-bold">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data petugas logistik di database.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahPetugas" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i>Daftarkan Petugas Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.petugas.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap petugas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username Login <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="Contoh: petugas_gudang" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Telepon</label>
                        <input type="text" name="telepon" class="form-control" placeholder="Masukkan nomor telepon">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password Akun <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info btn-sm text-white fw-bold">Daftarkan Petugas</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection