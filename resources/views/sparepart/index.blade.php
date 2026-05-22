@extends('layout.master')

@section('title', 'Data Sparepart')

@section('content')
<div class="card">
  <div class="card-header">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
      Tambah Sparepart
    </button>

    <form action="/sparepart/import" method="POST" enctype="multipart/form-data" class="d-inline float-right">
      @csrf
      <input type="file" name="file_excel" accept=".xlsx, .xls" required>
      <button type="submit" class="btn btn-success"><i class="fas fa-upload"></i> Import Excel/CSV</button>
    </form>
  </div>
  <div class="card-body">
    <table id="example1" class="table table-bordered">
      <thead>
        <tr>
          <th>Nama Part</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($spareparts as $s)
        <tr>
          <td>{{ $s->nama_part }}</td>
          <td>Rp {{ number_format($s->harga) }}</td>
          <td>{{ $s->stok }}</td>
          <td>
            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit{{ $s->id }}">
              <i class="fas fa-edit"></i> Edit
            </button>

            <form action="/sparepart/{{ $s->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus data ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i> Hapus
              </button>
            </form>
          </td>
        </tr>

        <div class="modal fade" id="modalEdit{{ $s->id }}">
          <div class="modal-dialog">
            <form action="/sparepart/{{ $s->id }}" method="POST">
              @csrf
              @method('PUT')
              <div class="modal-content">
                <div class="modal-header"><h5>Edit Sparepart</h5></div>
                <div class="modal-body">
                  <div class="form-group">
                    <label>Nama Part</label>
                    <input type="text" name="nama_part" class="form-control" value="{{ $s->nama_part }}" required>
                  </div>
                  <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" value="{{ $s->harga }}" required>
                  </div>
                  <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ $s->stok }}" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
              </div>
            </form>
          </div>
        </div>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalTambah">
  <div class="modal-dialog">
    <form action="/sparepart" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header"><h5>Tambah Sparepart</h5></div>
        <div class="modal-body">
          <input type="text" name="nama_part" class="form-control" placeholder="Nama Part" required>
          <input type="number" name="harga" class="form-control mt-2" placeholder="Harga" required>
          <input type="number" name="stok" class="form-control mt-2" placeholder="Stok" required>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
      </div>
    </form>
  </div>
</div>
@endsection