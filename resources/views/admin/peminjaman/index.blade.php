@extends('admin.layout.app')

@section('title', 'Pantauan Peminjaman Aset - Admin System')

@section('konten')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-3 shadow-sm">
        <h4 class="fw-bold text-dark mb-0">
            <i class="fas fa-boxes text-warning me-2"></i>Pantauan & Pengembalian Peminjaman Aset
        </h4>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary fw-bold rounded-pill px-3 shadow-sm">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success fw-bold border-0 shadow-sm mb-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold border-0 shadow-sm mb-3">
            <i class="fas fa-exclusions-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="card shadow border-0 p-4 rounded-3 bg-white">
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle m-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Peminjam</th>
                        <th>Nama Barang</th>
                        <th width="10%">Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th width="12%">Status</th>
                        <th width="15%">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @php $adaData = false; @endphp
                    
                    @if(isset($peminjaman) && count($peminjaman) > 0)
                        @foreach($peminjaman as $key => $row)
                            @php $adaData = true; @endphp
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td><i class="fas fa-user me-2 text-muted"></i>{{ $row->peminjam ?? $row->petugas }}</td>
                                <td>
                                    <span class="fw-bold d-block">{{ $row->nama_brg }}</span>
                                    <small class="text-muted">Kode: {{ $row->kode_brg }}</small>
                                </td>
                                <td class="text-center fw-bold text-primary">{{ $row->jml_pinjam }}</td>
                                <td class="text-center">{{ $row->tanggal_pinjam }}</td>
                                <td class="text-center text-muted">
                                    {{ $row->tanggal_kembali ?? 'Belum Kembali' }}
                                </td>
                                <td class="text-center">
                                    @if($row->status == 'Dipinjam')
                                        <span class="badge bg-warning text-dark px-3 py-2 w-100">Dipinjam</span>
                                    @else
                                        <span class="badge bg-success px-3 py-2 w-100">Sudah Kembali</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($row->status == 'Dipinjam')
                                        <form action="{{ route('admin.peminjaman.kembalikan', $row->id_peminjaman) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success fw-bold shadow-sm" onclick="return confirm('Konfirmasi bahwa barang fisik sudah diterima kembali di gudang?')">
                                                <i class="fas fa-undo me-1"></i> Diterima
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small fw-bold"><i class="fas fa-check-circle text-success me-1"></i> Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif

                    @if(!$adaData)
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5 fw-medium shadow-none bg-light">
                                <div class="mb-2 fs-3 text-secondary"><i class="fas fa-folder-open"></i></div>
                                Belum ada riwayat peminjaman aset kantor dari petugas.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection