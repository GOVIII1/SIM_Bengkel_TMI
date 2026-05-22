@extends('layout.master')

@section('title', 'Data Jasa Servis')

@section('content')
<div class="card">
  <div class="card-header">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
      Tambah Jasa
    </button>
  </div>
  <div class="card-body">
    <table id="example1" class="table table-bordered">
      <thead>
        <tr>
          <th>Nama Jasa / Servis</th>
          <th>Harga</th>
        </tr>
      </thead>
      <tbody>
        @foreach($jasas as $j)
        <tr>
          <td>{{ $j->nama_jasa }}</td>
          <td>{{ $j->harga }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalTambah">
  <div class="modal-dialog">
    <form action="/jasa" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header"><h5>Tambah Jasa Servis</h5></div>
        <div class="modal-body">
          <input type="text" name="nama_jasa" class="form-control" placeholder="Nama Jasa (Misal: Bore Up, Ganti Oli)" required>
          <input type="number" name="harga" class="form-control mt-2" placeholder="Harga Jasa" required>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
      </div>
    </form>
  </div>
</div>
@endsection