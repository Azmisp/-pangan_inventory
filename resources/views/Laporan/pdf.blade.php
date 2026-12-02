<style>
    table { width: 100%; border-collapse: collapse; font-family: sans-serif; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    h2 { text-align: center; }
</style>

<h2>Laporan Mutasi Stok</h2>
<p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

<table>
    <thead>
        <tr>
            <th>Waktu</th>
            <th>Nama Barang</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Petugas</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logMutasi as $log)
        <tr>
            <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $log->pangan->nama_pangan }}</td>
            <td>{{ $log->jenis_transaksi }}</td>
            <td>{{ $log->jumlah }}</td>
            <td>{{ $log->petugas }}</td>
        </tr>
        @endforeach
    </tbody>
</table>