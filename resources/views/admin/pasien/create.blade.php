@extends('layouts.dashboard')
@section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
      <div class="container mt-1">
    <h2>Tambah pasien</h2>
    <form action="/dashboard/pasien/store" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="dateInput">ID</label>
        <input type="text" class="form-control" name="id" id="dateInput" required>
    </div>

    <div>
    <select name="id_rs" id="filterRS">
    <option value="">Pilih Rumah Sakit</option>
    @foreach($rumahsakit_array as $rs)
        <option value="{{ $rs->id }}">{{ $rs->Nama_rs }}</option>
    @endforeach
</select>
</div>

<div class="form-group">
        <label for="dateInput">Nama Pasien</label>
        <input type="text" class="form-control" name="Nama_pasien" id="dateInput" required>
    </div>

    <div class="form-group">
        <label for="dateInput">Alamat</label>
        <input type="text" class="form-control" name="Alamat" id="dateInput" required>
    </div>

    <div class="form-group">
        <label for="dateInput">No Telepon</label>
        <input type="text" class="form-control" name="No_telepon" id="dateInput" required>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->    
@endsection
