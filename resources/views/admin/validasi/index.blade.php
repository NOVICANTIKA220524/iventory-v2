@extends('admin.layout.app')

@section('title', 'Validasi Ajuan Pengadaan - Admin System')

@section('konten')
<div class="card shadow border-0 p-4 rounded-3 bg-white">
    <h3 class="fw-bold text-dark mb-4"><i class="fas fa-tasks me-2 text-success"></i>Persetujuan Ajuan Pengadaan Barang (Petugas)</h3>
    
    @if(session('success'))
        <div class="alert alert-success fw-bold border-0 shadow-sm mb-3">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold border-0 shadow-sm mb-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle m-0">
            <thead class="table-dark text-center">
                <tr>
                    <th width="5%">No</th>
                    <th>No. Ajuan</th>
                    <th>Tanggal</th>
                    <th>Pengaju (Petugas)</th>
                    <th>Nama Barang</th>
                    <th width="12%">Jumlah Pengadaan</th>
                    <th width="15%">Status Saat Ini</th>
                    <th width="18%">Tindakan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ajuanBarang as $key => $row)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td class="fw-bold text-primary text-center">#{{ $row->no_ajuan }}</td>
                        <td class="text-center">{{ $row->tanggal }}</td>
                        <td><i class="fas fa-user me-2 text-muted"></i>{{ $row->petugas }}</td>
                        <td>
                            <span class="fw-bold d-block">{{ $row->nama_brg }}</span>
                            <small class="text-muted">Kode: {{ $row->kode_brg }}</small>
                        </td>
                        <td class="text-center fw-bold text-success">+{{ $row->jml_ajuan }}</td>
                        <td class="text-center">
                            @if($row->val == 1)
                                <span class="badge bg-success px-3 py-2 w-100">Disetujui</span>
                            @elseif($row->val == 2)
                                <span class="badge bg-danger px-3 py-2 w-100">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-2 w-100">Pending</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($row->val == 0)
                                <form action="{{ route('admin.validasi.proses', $row->no_ajuan) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="1">
                                    <button type="submit" class="btn btn-sm btn-success me-1 fw-bold shadow-sm" onclick="return confirm('Setujui pengadaan ini? Stok di tb_barang akan otomatis bertambah.')">
                                        <i class="fas fa-check"></i> Setuju
                                    </button>
                                </form>

                                <form action="{{ route('admin.validasi.proses', $row->no_ajuan) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="2">
                                    <button type="submit" class="btn btn-sm btn-danger fw-bold shadow-sm" onclick="return confirm('Yakin ingin menolak ajuan pengadaan ini?')">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small fw-bold"><i class="fas fa-lock me-1"></i> Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data ajuan pengadaan barang dari petugas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection