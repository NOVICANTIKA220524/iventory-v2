@extends('petugas.layout.app')

@section('title', 'Ajuan Pengadaan Barang - Petugas')

@section('konten')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-warning text-dark py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-file-invoice me-2"></i> Buat Ajuan Pengadaan</h6>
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

                    <form action="{{ route('petugas.ajuan.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Pilih Barang</label>
                            <select name="kode_brg" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Barang --</option>
                                @foreach($barang as $b)
                                    <option value="{{ $b->kode_brg }}">
                                        {{ $b->kode_brg }} - {{ $b->nama_brg }} (Stok: {{ $b->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Jumlah Ajuan (Qty)</label>
                            <input type="number" name="jml_ajuan" class="form-control" min="1" placeholder="Masukkan jumlah kebutuhan..." required>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-bold py-2 shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Ajuan ke Admin
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-list me-2"></i> Log Status Riwayat Ajuan Saya</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3" width="18%">No. Ajuan</th>
                                    <th class="py-3">Tanggal</th>
                                    <th class="py-3">Nama Barang</th>
                                    <th class="py-3 text-center">Jml Ajuan</th>
                                    <th class="px-4 py-3 text-center" width="20%">Status (Val)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ajuanBarang as $row)
                                    <tr>
                                        <td class="px-4 fw-bold text-primary">#{{ $row->no_ajuan }}</td>
                                        <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                                        <td>{{ $row->nama_brg }} <br><small class="text-muted">Kode: {{ $row->kode_brg }}</small></td>
                                        <td class="text-center fw-bold">{{ $row->jml_ajuan }}</td>
                                        <td class="px-4 text-center">
                                            @if($row->val == 1)
                                                <span class="badge bg-success px-2.5 py-1.5 w-100"><i class="fas fa-check-circle me-1"></i> Disetujui</span>
                                            @elseif($row->val == 2)
                                                <span class="badge bg-danger px-2.5 py-1.5 w-100"><i class="fas fa-times-circle me-1"></i> Ditolak</span>
                                            @else
                                                <span class="badge bg-warning text-dark px-2.5 py-1.5 w-100"><i class="fas fa-clock me-1"></i> Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat ajuan pengadaan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection