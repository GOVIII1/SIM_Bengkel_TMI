<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Bengkel Teja</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2 class="text-center">LAPORAN PENDAPATAN BENGKEL TEJA</h2>
    <p>Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $t)
            <tr>
                <td>TRX-00{{ $t->id }}</td>
                <td>{{ $t->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $t->nama_pelanggan }}</td>
                <td>Rp {{ number_format($t->total_bayar) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>