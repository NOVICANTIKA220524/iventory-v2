@extends('admin.layout.app')

@section('title', 'Log Pengambilan ATK - Admin System')

@section('konten')
<div class="card shadow border-0 p-4 rounded-3 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">
            <i class="fas fa-history me-2 text-primary"></i>Log Riwayat Pengambilan ATK
        </h3>
        <span class="badge bg-primary px-3 py-2 fs-6">Total Transaksi: {{ $logPengambilan->count() }}</span>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle m-0">
            <thead class="table-dark text-center">
                <tr>
                    <th width="5%">No</th>
                    <th>Tanggal Ambil</th>
                    <th>Nama Petugas</th>
                    <th>Nama Barang</th>
                    <th width="15%">Jumlah Diambil</th>
                    <th>Keterangan / Keperluan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logPengambilan as $key => $row)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td class="text-center fw-medium">{{ $row->tanggal_out }}</td>
                        <td><i class="fas fa-user me-2 text-muted"></i>{{ $row->petugas }}</td>
                        <td>
                            <span class="fw-bold d-block">{{ $row->nama_brg }}</span>
                            <small class="text-muted">Kode: {{ $row->kode_brg }}</small>
                        </td>
                        <td class="text-center fw-bold text-danger">-{{ $row->jml_keluar }}</td>
                        <td>{{ $row->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pengambilan barang (ATK) oleh petugas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection