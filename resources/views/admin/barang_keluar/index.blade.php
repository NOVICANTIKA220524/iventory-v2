@extends('admin.layout.app')

@section('title', 'Data Barang Keluar - Admin System')

@section('konten')
<div class="container-fluid p-0">
    
    @if(session('success'))
        <div class="alert alert-success fw-bold border-0 shadow-sm mb-3">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold border-0 shadow-sm mb-3">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">
                <i class="fas fa-box-open me-2 text-danger"></i>Transaksi Data Barang Keluar
            </h4>
            </div>

        <form action="{{ route('admin.barang_keluar.index') }}" method="GET" class="row g-3 mb-4 align-items-end bg-light p-3 rounded">
            <div class="col-md-3">
                <label class="form-label fw-bold small text-muted">Bulan</label>
                <select name="bulan" class="form-select form-select-sm">
                    <option value="">-- Semua Bulan --</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small text-muted">Tahun</label>
                <select name="tahun" class="form-select form-select-sm">
                    <option value="">-- Semua Tahun --</option>
                    @foreach($daftarTahun as $t)
                        <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 d-flex justify-content-start gap-2">
                <button type="submit" class="btn btn-sm btn-primary px-3 fw-bold"><i class="fas fa-filter me-1"></i> Filter</button>
                <a href="{{ route('admin.barang_keluar.index') }}" class="btn btn-sm btn-secondary px-3 fw-bold"><i class="fas fa-sync-alt"></i> Reset</a>
                <a href="{{ route('admin.barang_keluar.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="btn btn-sm btn-success px-3 fw-bold ms-auto">
                    <i class="fas fa-download me-1"></i> Unduh Laporan
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle m-0">
                <thead class="table-dark text-center small text-nowrap">
                    <tr>
                        <th>No Keluar</th>
                        <th>No Ajuan</th>
                        <th>Tgl Ajuan</th>
                        <th>Tgl Keluar</th>
                        <th>Petugas Pengambil</th>
                        <th>Kode Barang</th>
                        <th>Barang</th>
                        <th>Jml Ajuan</th>
                        <th>Stok Record</th>
                        <th>Jml Keluar</th>
                        <th>Admin Penanggungjawab</th>
                        <th width="8%">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($barangKeluar as $row)
                    <tr>
                        <td class="text-center fw-bold text-danger">{{ $row->no_brg_out }}</td>
                        <td class="text-center text-primary fw-bold">{{ $row->no_ajuan }}</td>
                        <td class="text-center">{{ $row->tanggal_ajuan }}</td>
                        <td class="text-center fw-bold">{{ $row->tanggal_out }}</td>
                        <td>{{ $row->petugas }}</td>
                        <td class="text-center"><span class="badge bg-secondary">{{ $row->kode_brg }}</span></td>
                        <td class="fw-bold">{{ $row->nama_brg }}</td>
                        <td class="text-center">{{ $row->jml_ajuan }}</td>
                        <td class="text-center text-muted">{{ $row->stok }}</td>
                        <td class="text-center bg-light fw-bold text-danger">{{ $row->jml_keluar }}</td>
                        <td class="text-center"><span class="badge bg-dark">{{ $row->admin }}</span></td>
                        <td class="text-center">
                            <form action="{{ route('admin.barang_keluar.destroy', $row->no_brg_out) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus riwayat pengeluaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus Riwayat">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center text-muted py-4">Tidak ada data transaksi barang keluar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted small">
                Menampilkan {{ $barangKeluar->firstItem() ?? 0 }} sampai {{ $barangKeluar->lastItem() ?? 0 }} dari {{ $barangKeluar->total() }} data transaksi.
            </div>
            <div>
                {{ $barangKeluar->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>
@endsection