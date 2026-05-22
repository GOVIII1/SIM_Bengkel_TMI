<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Sparepart;
use App\Models\Jasa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\Mail;
use App\Mail\LaporanMail;

class TransaksiController extends Controller
{
    public function index() {
    $transaksis = Transaksi::all();
    return view('transaksi.index', compact('transaksis'));
}
    public function create() {
        // Ambil barang yang stoknya masih ada aja
        $spareparts = Sparepart::query()->where('stok', '>', 0)->get();
        $jasas = Jasa::all();
        
        return view('transaksi.create', compact('spareparts', 'jasas'));
    }

    // Ini fungsi nyimpen dan ngitung rumusnya nanti
    public function store(Request $request) {
        # 1. Ambil data harga barang & jasa dari database berdasarkan pilihan
        $part = Sparepart::query()->find($request->sparepart_id);
        $jasa = Jasa::query()->find($request->jasa_id);

        # 2. LOGIKA RUMUS (Mengeksekusi Poin 8 Ujian)
        $subtotal_part = $part->harga * $request->qty;
        $subtotal_jasa = $jasa->harga;
        $total_bayar = $subtotal_part + $subtotal_jasa;

        # Bikin Logika Diskon: Kalau total belanja lebih dari 500rb, diskon 10%
        if ($total_bayar > 500000) {
            $diskon = $total_bayar * 0.10;
            $total_bayar = $total_bayar - $diskon;
        }

        # 3. Simpan data ke Tabel Master Transaksi
        $transaksi = Transaksi::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'total_bayar' => $total_bayar,
        ]);

        # 4. Simpan ke Detail Transaksi (Ini Join Table-nya)
        # Detail Sparepart
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'jenis_item' => 'sparepart',
            'item_id' => $part->id,
            'qty' => $request->qty,
            'subtotal' => $subtotal_part
        ]);

        # Detail Jasa Servis
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'jenis_item' => 'jasa',
            'item_id' => $jasa->id,
            'qty' => 1,
            # Jasa qty-nya selalu 1 aja biar simpel
            'subtotal' => $subtotal_jasa
        ]);

        # 5. Otomatis ngurangin stok sparepart di database
        $part->stok = $part->stok - $request->qty;
        $part->save();

        # 6. Balik ke form lagi bawa pesan sukses
        return redirect()->back()->with('success', 'Transaksi Sukses! Total Bayar: Rp ' . number_format($total_bayar));
    }

  
    public function cetak(string $id) {
        $transaksi = Transaksi::query()->find($id);
        $details = TransaksiDetail::query()->where('transaksi_id', $id)->get();

        foreach($details as $d) {
            if($d->jenis_item == 'sparepart') {
                # Tambahin ?-> biar ga error kalo datanya udah dihapus dari master
                $d->nama_item = Sparepart::query()->find($d->item_id)?->nama_part ?? 'Sparepart (Dihapus)';
            } else {
                # Jasa juga sekalian dipakein pengaman
                $d->nama_item = Jasa::query()->find($d->item_id)?->nama_jasa ?? 'Jasa (Dihapus)';
            }
        }

        $pdf = Pdf::loadView('transaksi.cetak', compact('transaksi', 'details'));
        return $pdf->download('struk_TRX-00'.$transaksi->id.'.pdf');
    }
    // Fungsi buat export data ke Excel/CSV
    public function exportExcel() {
        $transaksis = Transaksi::all();
        
        // Tentukan nama file download-nya
        $filename = "laporan_transaksi_" . date('Y-m-d') . ".csv";
        
        // Atur header browser biar otomatis download file
        header("Content-Type: text/csv");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        $output = fopen("php://output", "w");
        
        // Bikin baris judul kolom di Excel
        fputcsv($output, ['ID Transaksi', 'Tanggal', 'Nama Pelanggan', 'Total Bayar']);
        
        // Masukin semua datanya ke baris-baris Excel
        foreach ($transaksis as $t) {
            fputcsv($output, [
                'TRX-00' . $t->id,
                $t->created_at->format('d-m-Y H:i'),
                $t->nama_pelanggan,
                $t->total_bayar
            ]);
        }
        
        fclose($output);
        exit;
    }

    public function kirimEmail() {
        $email_tujuan = 'goviii507@gmail.com'; 
        
        # Logika utamanya: "Hei Mail, kirim ke $email_tujuan, gunakan format LaporanMail"
        Mail::to($email_tujuan)->send(new LaporanMail());

        return redirect()->back()->with('success', 'Email berhasil terkirim!');
    }

    // Fungsi buat export ALL transaksi ke PDF
    public function exportPdf() {
        $transaksis = Transaksi::all();
        
        // Panggil view khusus laporan
        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksis'));
        
        // Otomatis download file laporan_transaksi.pdf
        return $pdf->download('laporan_transaksi_' . date('Y-m-d') . '.pdf');
    }
}