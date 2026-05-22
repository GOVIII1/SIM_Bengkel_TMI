@extends('layout.master')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Form Input Pembayaran</h3>
      </div>
      
      <form action="/transaksi" method="POST">
        @csrf
        <div class="card-body">
          
          <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama pelanggan..." required>
          </div>

          <div class="form-group">
            <label>Beli Sparepart</label>
            <select name="sparepart_id" class="form-control" required>
              <option value="">-- Pilih Sparepart --</option>
              @foreach($spareparts as $part)
                <option value="{{ $part->id }}">{{ $part->nama_part }} - Rp {{ number_format($part->harga) }} (Sisa Stok: {{ $part->stok }})</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Jumlah (Qty) Sparepart</label>
            <input type="number" name="qty" class="form-control" value="1" min="1" required>
          </div>

          <div class="form-group">
            <label>Pilih Jasa Servis</label>
            <select name="jasa_id" class="form-control" required>
              <option value="">-- Pilih Jasa --</option>
              @foreach($jasas as $jasa)
                <option value="{{ $jasa->id }}">{{ $jasa->nama_jasa }} - Rp {{ number_format($jasa->harga) }}</option>
              @endforeach
            </select>
          </div>

        </div>
        
        <div class="card-footer">
          <button type="submit" class="btn btn-success"><i class="fas fa-calculator"></i> Hitung & Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection