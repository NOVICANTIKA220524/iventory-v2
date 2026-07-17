@extends('admin.layout.app')

@section('title', 'Data Barang Masuk - Admin System')

@section('konten')
<div class="container-fluid p-0">
    
    @if(session('success'))
        <div class="alert alert-success fw-bold border-0 shadow-sm mb-3">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold border-0 shadow-sm mb-3">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-3">
            <ul class="mb-0 fw-bold small">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-triangle me-1"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">
                <i class="fas fa-box me-2 text-success"></i>Transaksi Data Barang Masuk
            </h4>
            <button type="button" class="btn btn-success btn-sm fw-bold px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMasuk">
                <i class="fas fa-plus me-1"></i> Input Barang Masuk
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle m-0">
                <thead class="table-dark text-center small text-nowrap">
                    <tr>
                        <th>ID Masuk</th>
                        <th>Tanggal / Jam</th>
                        <th>No. Invoice</th>
                        <th>Supplier</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jml Masuk</th>
                        <th>Stok Record</th>
                        <th>Petugas</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($barangMasuk as $row)
                    <tr>
                        <td class="text-center fw-bold text-success">{{ $row->id_brg_in }}</td>
                        <td class="text-center">{{ $row->tanggal }} <span class="text-muted">({{ $row->jam }})</span></td>
                        <td>{{ $row->noinv }}</td>
                        <td>{{ $row->supplier }}</td>
                        <td class="text-center"><span class="badge bg-secondary">{{ $row->kode_brg }}</span></td>
                        <td class="fw-bold">{{ $row->nama_brg }}</td>
                        <td class="text-center bg-light fw-bold text-success">{{ $row->jml_masuk }}</td>
                        <td class="text-center text-muted">{{ $row->stok }}</td>
                        <td>{{ $row->petugas }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <button class="btn btn-sm btn-outline-warning p-1 px-2" data-bs-toggle="modal" data-bs-target="#modalEditMasuk{{ $row->id_brg_in }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <form action="{{ route('admin.barang-masuk.destroy', $row->id_brg_in) }}" method="POST" onsubmit="return confirm('Menghapus data ini akan mengurangi stok master barang secara otomatis. Yakin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEditMasuk{{ $row->id_brg_in }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content text-start">
                                <div class="modal-header bg-warning text-dark">
                                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Transaksi Barang Masuk</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.barang-masuk.update', $row->id_brg_in) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Barang (Kunci/Permanen)</label>
                                            <input type="text" class="form-control form-control-sm bg-light" value="{{ $row->kode_brg }} - {{ $row->nama_brg }}" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">No. Invoice <span class="text-danger">*</span></label>
                                            <input type="text" name="noinv" class="form-control form-control-sm" value="{{ $row->noinv }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Supplier <span class="text-danger">*</span></label>
                                            <input type="text" name="supplier" class="form-control form-control-sm" value="{{ $row->supplier }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Jumlah Barang Masuk <span class="text-danger">*</span></label>
                                            <input type="number" name="jml_masuk" class="form-control form-control-sm" min="1" value="{{ $row->jml_masuk }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning btn-sm fw-bold">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">Tidak ada riwayat barang masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted small">
                Menampilkan {{ $barangMasuk->firstItem() ?? 0 }} sampai {{ $barangMasuk->lastItem() ?? 0 }} dari {{ $barangMasuk->total() }} transaksi.
            </div>
            <div>
                {{ $barangMasuk->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahMasuk" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-box-open me-2"></i>Input Barang Masuk Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.barang-masuk.store') }}" method="POST">
                @csrf
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Invoice <span class="text-danger">*</span></label>
                        <input type="text" name="noinv" class="form-control form-control-sm" placeholder="Contoh: 202606001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Supplier / Vendor Pengirim <span class="text-danger">*</span></label>
                        <input type="text" name="supplier" class="form-control form-control-sm" placeholder="Nama PT atau Distributor" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Barang Master <span class="text-danger">*</span></label>
                        <select name="kode_brg" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($masterBarang as $b)
                                <option value="{{ $b->kode_brg }}">{{ $b->kode_brg }} - {{ $b->nama_brg }} (Stok Saat Ini: {{ $b->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kuantitas Masuk <span class="text-danger">*</span></label>
                        <input type="number" name="jml_masuk" class="form-control form-control-sm" min="1" placeholder="0" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm fw-bold">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection