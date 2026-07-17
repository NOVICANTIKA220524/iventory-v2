<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Keluar Gudang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="container mt-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-uppercase">Laporan Riwayat Pengeluaran Barang</h3>
            <h5>Sistem Manajemen Logistik Gudang</h5>
            <p class="text-muted">
                Periode: 
                {{ $bulan ? \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') : 'Semua Bulan' }} 
                {{ $tahun ?? 'Semua Tahun' }}
            </p>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>No Out</th>
                    <th>No Ajuan</th>
                    <th>Tgl Keluar</th>
                    <th>Petugas</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Jml Minta</th>
                    <th>Jml Keluar</th>
                    <th>Validator</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dataLaporan as $row)
                <tr>
                    <td class="text-center fw-bold">{{ $row->no_brg_out }}</td>
                    <td class="text-center">{{ $row->no_ajuan }}</td>
                    <td class="text-center">{{ $row->tanggal_out }}</td>
                    <td>{{ $row->petugas }}</td>
                    <td class="text-center">{{ $row->kode_brg }}</td>
                    <td>{{ $row->nama_brg }}</td>
                    <td class="text-center">{{ $row->jml_ajuan }}</td>
                    <td class="text-center fw-bold">{{ $row->jml_keluar }}</td>
                    <td>{{ $row->admin }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between mt-5 pt-3">
            <div></div>
            <div class="text-center" style="width: 200px;">
                <p>Bandar Lampung, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
                <p class="fw-bold" style="margin-top: 60px;">( Kepala Gudang / Admin )</p>
            </div>
        </div>
    </div>

</body>
</html>