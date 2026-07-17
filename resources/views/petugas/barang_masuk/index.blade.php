@extends('petugas.layout.app')

@section('title', 'Data Barang Masuk - Petugas')

@section('konten')
<div class="card shadow p-4 border-0 rounded-3">
    <h3 class="fw-bold text-secondary mb-4"><i class="fas fa-cart-arrow-down me-2 text-success"></i>Data Barang Masuk</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middlemb-0" width="100%">
            <thead class="table-dark">
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>No. Invoice</th>
                    <th>Tanggal & Jam</th>
                    <th>Supplier</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Jumlah Masuk</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangMasuk as $key => $row)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $row->noinv }}</td>
                        <td>{{ $row->tanggal }} <small class="text-muted">({{ $row->jam }})</small></td>
                        <td>{{ $row->supplier }}</td>
                        <td><span class="badge bg-secondary">{{ $row->kode_brg }}</span></td>
                        <td>{{ $row->nama_brg }}</td>
                        <td class="text-center"><span class="badge bg-success px-3 py-2 fs-6">{{ $row->jml_masuk }}</span></td>
                        <td>{{ $row->petugas }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data barang masuk di database.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection