@extends('admin.layout.app')

@section('title', 'Data Rak - Admin')

@section('konten')
<div class="container-fluid p-0">
    
    @if(session('success'))
        <div class="alert alert-success fw-bold border-0 shadow-sm mb-3">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-secondary mb-0">
                <i class="fas fa-layer-group me-2 text-info"></i>Data Rak / Lokasi Penyimpanan
            </h4>
            <button type="button" class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahRak">
                <i class="fas fa-plus me-1"></i> Tambah Rak
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="8%">No</th>
                        <th>Nama Rak / Lokasi</th>
                        <th>Keterangan</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataRak as $key => $rak)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><span class="fw-bold text-primary">{{ $rak->nama_rak }}</span></td>
                        <td>{{ $rak->keterangan ?? '-' }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-warning btn-sm fw-bold shadow-sm me-1" data-bs-toggle="modal" data-bs-target="#modalEditRak{{ $rak->id_rak }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            
                            <form action="{{ route('admin.rak.destroy', $rak->id_rak) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data rak ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm fw-bold shadow-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEditRak{{ $rak->id_rak }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-warning text-dark">
                                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Data Rak</h5>
                                    <button type="button" class="btn-close" data-bs-toggle="modal text-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.rak.update', $rak->id_rak) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nama Rak / Lokasi</label>
                                            <input type="text" name="nama_rak" class="form-control" value="{{ $rak->nama_rak }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Keterangan</label>
                                            <textarea name="keterangan" class="form-control" rows="3">{{ $rak->keterangan }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning fw-bold text-dark">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">Belum ada data rak di database.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahRak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus me-2"></i>Tambah Rak Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.rak.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Rak / Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_rak" class="form-control" placeholder="Contoh: RAK 005" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Lantai 2 Bagian Barat / Khusus Barang Elektronik"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection