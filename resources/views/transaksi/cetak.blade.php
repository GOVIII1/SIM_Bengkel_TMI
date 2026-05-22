<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: monospace; width: 300px; margin: 0 auto; padding: 20px; border: 1px solid #000; }
        .center { text-align: center; }
        .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border-bottom: 1px dashed #000; padding: 5px 0; }
    </style>
</head>
<body>

    <div class="center">
        <h2>BENGKEL TEJA</h2>
        <p>Jl. Cilacap No. 123<br>Telp: 08123456789</p>
        <hr style="border: 1px dashed #000;">
    </div>

    <p>
        Nota  : #TRX-00{{ $transaksi->id }}<br>
        Tgl   : {{ $transaksi->created_at->format('d/m/Y H:i') }}<br>
        Kasir : Admin<br>
        Pelanggan: {{ $transaksi->nama_pelanggan }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $d)
            <tr>
                <td>{{ $d->nama_item }}</td>
                <td class="center">{{ $d->qty }}</td>
                <td class="right">{{ number_format($d->subtotal) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3 class="right">TOTAL: Rp {{ number_format($transaksi->total_bayar) }}</h3>

    <div class="center" style="margin-top: 20px;">
        <p>*** TERIMA KASIH ***<br>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>

</body>
</html>