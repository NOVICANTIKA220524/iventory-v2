@extends('admin.layout.app')

@section('title', 'Master Barang - Admin System')

@section('konten')
<div class="container-fluid p-0">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show fw-bold shadow-sm border-0 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show fw-bold shadow-sm border-0 mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> Gagal memproses data! Periksa kembali inputan:
            <ul class="mb-0 mt-1 fw-normal">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow border-0 p-4 rounded-3 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark m-0">
                <i class="fas fa-boxes me-2 text-success"></i>Data Master Barang
            </h4>
            <button type="button" class="btn btn-success text-white fw-bold btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                <i class="fas fa-plus me-2"></i>Tambah Barang
            </button>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle m-0">
                <thead class="table-dark">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th>Nama Barang</th>
                        <th width="10%" class="text-center">Stok</th>
                        <th>Rak</th> 
                        <th>Supplier</th> 
                        <th>Keterangan</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_barang as $key => $b)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td class="fw-bold">{{ $b->nama_brg }}</td>
                        <td class="text-center fw-bold text-primary">{{ $b->stok }}</td>
                        
                        <!-- MENAMPILKAN TEXT RAK LANGSUNG DARI KOLOM -->
                        <td>
                            <span class="badge bg-info text-dark fw-bold">
                                {{ $b->rak ?? '-' }}
                            </span>
                        </td>
                        
                        <!-- MENAMPILKAN TEXT SUPPLIER LANGSUNG DARI KOLOM -->
                        <td>{{ $b->supplier ?? '-' }}</td>
                        
                        <td>{{ $b->keterangan ?? '-' }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-warning text-white fw-bold me-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditBarang{{ $b->kode_brg }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <form action="{{ route('admin.barang.destroy', ['kode_brg' => $b->kode_brg]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger fw-bold shadow-sm">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- MODAL EDIT -->
                    <div class="modal fade" id="modalEditBarang{{ $b->kode_brg }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-warning text-white">
                                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Data Barang</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.barang.update', ['kode_brg' => $b->kode_brg]) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body text-start">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nama Barang</label>
                                            <input type="text" name="nama_brg" class="form-control" value="{{ $b->nama_brg }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Stok Barang</label>
                                            <input type="number" name="stok" class="form-control" value="{{ $b->stok }}" min="0" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Keterangan</label>
                                            <textarea name="keterangan" class="form-control" rows="3">{{ $b->keterangan }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Pilih Rak <span class="text-danger">*</span></label>
                                            <select name="rak" class="form-control" required>
                                                <option value="">-- Pilih Rak --</option>
                                                @foreach($data_rak as $r)
                                                    <!-- value diisi nama_rak agar sesuai isi DB -->
                                                    <option value="{{ $r->nama_rak }}" {{ $b->rak == $r->nama_rak ? 'selected' : '' }}>
                                                        {{ $r->nama_rak }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Pilih Supplier <span class="text-danger">*</span></label>
                                            <select name="supplier" class="form-control" required>
                                                <option value="">-- Pilih Supplier --</option>
                                                @foreach($data_supplier as $s)
                                                    <!-- value diisi nama_sup agar sesuai isi DB -->
                                                    <option value="{{ $s->nama_sup }}" {{ $b->supplier == $s->nama_sup ? 'selected' : '' }}>
                                                        {{ $s->nama_sup }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning btn-sm text-white fw-bold shadow-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data master barang di database.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambahBarang" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus me-2"></i>Tambah Barang Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.barang.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_brg" class="form-control" placeholder="Masukkan nama barang" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Stok Awal <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control" min="0" placeholder="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan tambahan jika ada"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Rak <span class="text-danger">*</span></label>
                        <select name="rak" class="form-control" required>
                            <option value="">-- Pilih Rak --</option>
                            @foreach($data_rak as $r)
                                <!-- value diisi nama_rak -->
                                <option value="{{ $r->nama_rak }}">{{ $r->nama_rak }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Supplier <span class="text-danger">*</span></label>
                        <select name="supplier" class="form-control" required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($data_supplier as $s)
                                <!-- value diisi nama_sup -->
                                <option value="{{ $s->nama_sup }}">{{ $s->nama_sup }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm text-white fw-bold shadow-sm">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection