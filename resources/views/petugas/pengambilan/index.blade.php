@extends('petugas.layout.app')

@section('title', 'Pengambilan ATK & Mandiri')

@section('konten')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-hand-holding me-2"></i> Form Ambil Barang Instan</h6>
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

                    <form action="{{ route('petugas.pengambilan.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Pilih Barang</label>
                            <select name="kode_brg" class="form-select @error('kode_brg') is-invalid @enderror" required>
                                <option value="" selected disabled>-- Pilih Barang Tersedia --</option>
                                @foreach($tb_barang as $b)
                                    <option value="{{ $b->kode_brg }}">
                                        {{ $b->kode_brg }} - {{ $b->nama_brg }} (Stok: {{ $b->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('kode_brg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Jumlah Ambil (Qty)</label>
                            <input type="number" name="qty" class="form-control @error('qty') is-invalid @enderror" min="1" placeholder="Masukkan jumlah..." required>
                            @error('qty')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Keperluan / Keterangan</label>
                            <textarea name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" rows="3" placeholder="Contoh: Untuk operasional administrasi divisi keuangan atas nama dan karyawan bidang / divisi" required></textarea>
                            @error('keperluan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                            <i class="fas fa-check me-2"></i> Proses Pengambilan
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-history me-2"></i> Riwayat Pengambilan Saya</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3">No Nota</th>
                                    <th class="py-3">Tanggal</th>
                                    <th class="py-3">Nama Barang</th>
                                    <th class="py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3">Sisa Stok Sistem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($riwayat->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat pengambilan barang.</td>
                                    </tr>
                                @else
                                    @foreach($riwayat as $r)
                                        <tr>
                                            <td class="px-4 fw-semibold text-primary">#{{ $r->no_brg_out }}</td>
                                            <td>{{ \Carbon\Carbon::parse($r->tanggal_out)->format('d-m-Y') }}</td>
                                            <td>{{ $r->nama_brg }} <br><small class="text-muted">Kode: {{ $r->kode_brg }}</small></td>
                                            <td class="text-center fw-bold"><span class="badge bg-secondary px-2.5 py-1.5 fs-7">{{ $r->jml_keluar }}</span></td>
                                            <td class="px-4 text-muted small">Sisa Stok Gudang: {{ $r->stok }}</td>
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