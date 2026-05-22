@extends('layout.master')

@section('title', 'Data Transaksi')

@section('content')
<div class="card">
  <div class="card-header">
    <a href="/transaksi/create" class="btn btn-primary">Tambah Transaksi Baru</a>
    
    <div class="card-tools">
      <a href="/transaksi/export/excel" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Export Excel</a>
      <a href="/transaksi/export/pdf" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> Export PDF</a>
      <a href="/transaksi/kirim-email" class="btn btn-info btn-sm"> <i class="fas fa-envelope"></i> Buat Laporan ke Gmail</a>
    </div>
  </div>
  <div class="card-body">
    <table id="example1" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID Trx</th>
          <th>Tanggal</th>
          <th>Nama Pelanggan</th>
          <th>Total Bayar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($transaksis as $t)
        <tr>
          <td>#TRX-00{{ $t->id }}</td>
          <td>{{ $t->created_at->format('d M Y H:i') }}</td>
          <td>{{ $t->nama_pelanggan }}</td>
          <td>Rp {{ number_format($t->total_bayar) }}</td>
          <td>
           <a href="/transaksi/{{ $t->id }}/cetak" target="_blank" class="btn btn-warning btn-sm"><i class="fas fa-print"></i> Cetak Struk</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection