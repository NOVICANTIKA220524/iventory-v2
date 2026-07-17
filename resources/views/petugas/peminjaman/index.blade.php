@extends('petugas.layout.app')

@section('title', 'Peminjaman Aset Kantor')

@section('konten')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-info text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-boxes-packing me-2"></i> Form Pinjam Aset Instan</h6>
                </div>
                <div class="card-body p-4">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('petugas.peminjaman.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Nama Peminjam / Unit</label>
                            <input type="text" name="peminjam" class="form-control" placeholder="Contoh: Kantor Cabang A / Divisi IT" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Pilih Barang Aset</label>
                            <select name="kode_brg" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Barang Tersedia --</option>
                                @foreach($tb_barang as $b)
                                    <option value="{{ $b->kode_brg }}">
                                        {{ $b->kode_brg }} - {{ $b->nama_brg }} (Stok: {{ $b->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Jumlah Pinjam (Qty)</label>
                            <input type="number" name="jml_pinjam" class="form-control" min="1" placeholder="Masukkan jumlah..." required>
                        </div>

                        <button type="submit" class="btn btn-info text-white w-100 fw-bold py-2 shadow-sm">
                            <i class="fas fa-share me-2"></i> Proses Pinjam Barang
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-list me-2"></i> Riwayat Status Logistik Peminjaman</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3">No Pinjam</th>
                                    <th class="py-3">Peminjam</th>
                                    <th class="py-3">Nama Barang</th>
                                    <th class="py-3 text-center">Jumlah</th>
                                    <th class="py-3">Status Logistik</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($peminjamans->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada data barang dipinjam.</td>
                                    </tr>
                                @else
                                    @foreach($peminjamans as $p)
                                        <tr>
                                            <td class="px-4 fw-semibold text-dark">{{ $p->no_peminjaman }}</td>
                                            <td><span class="fw-medium">{{ $p->peminjam }}</span><br><small class="text-muted">Tgl: {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</small></td>
                                            <td>{{ $p->nama_brg }}</td>
                                            <td class="text-center fw-bold">{{ $p->jml_pinjam }}</td>
                                            <td>
                                                @if($p->status == 'Dipinjam')
                                                    <span class="badge bg-warning text-dark px-2.5 py-1.5"><i class="fas fa-clock me-1"></i> Sedang Dipinjam</span>
                                                @else
                                                    <span class="badge bg-success px-2.5 py-1.5"><i class="fas fa-circle-check me-1"></i> Dikembalikan</span>
                                                    <br><small class="text-muted fs-7">Tgl: {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</small>
                                                @endif
                                            </td>
                                            <td class="px-4 text-center">
                                                @if($p->status == 'Dipinjam')
                                                    <form action="{{ route('petugas.peminjaman.kembalikan', $p->id_peminjaman) }}" method="POST" onsubmit="return confirm('Apakah barang ini sudah benar-benar dikembalikan ke dalam gudang?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success fw-bold px-3 rounded-pill shadow-sm">
                                                            <i class="fas fa-rotate-left me-1"></i> Pulangkan
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="btn btn-sm btn-light text-muted border px-3 rounded-pill" disabled>
                                                        <i class="fas fa-check-double"></i> Selesai
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection