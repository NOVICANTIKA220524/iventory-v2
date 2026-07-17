@extends('admin.layout.app')

@section('title', 'Data Supplier - Admin System')

@section('konten')
<div class="card shadow border-0 p-4 rounded-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0"><i class="fas fa-truck me-2 text-info"></i>Data Supplier</h3>
        <button type="button" class="btn btn-info text-white fw-bold btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSupplier">
            <i class="fas fa-plus me-2"></i>Tambah Supplier
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle m-0">
            <thead class="table-dark text-center">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Supplier</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data_supplier as $key => $s)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $s->nama_sup }}</td>
                    <td>{{ $s->telepon_sup }}</td>
                    <td>{{ $s->alamat_sup }}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning text-white fw-bold me-1" data-bs-toggle="modal" data-bs-target="#modalEditSupplier{{ $s->id_sup }}">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <form action="{{ route('admin.supplier.destroy', $s->id_sup) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger fw-bold">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="modalEditSupplier{{ $s->id_sup }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-warning text-white">
                                <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Data Supplier</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('admin.supplier.update', $s->id_sup) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body text-start">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nama Supplier</label>
                                        <input type="text" name="nama_sup" class="form-control" value="{{ $s->nama_sup }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">No. Telepon</label>
                                        <input type="text" name="telepon_sup" class="form-control" value="{{ $s->telepon_sup }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Alamat</label>
                                        <textarea name="alamat_sup" class="form-control" rows="3" required>{{ $s->alamat_sup }}</textarea>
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
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data supplier di database.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahSupplier" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus me-2"></i>Tambah Supplier Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.supplier.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" name="nama_sup" class="form-control" placeholder="Masukkan nama supplier" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="telepon_sup" class="form-control" placeholder="Contoh: 0812xxxxxxxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat_sup" class="form-control" rows="3" placeholder="Masukkan alamat supplier" required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info btn-sm text-white fw-bold">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection