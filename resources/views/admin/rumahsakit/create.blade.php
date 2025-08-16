@extends('layouts.dashboard')
@section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
      <div class="container mt-1">
    <h2>Tambah rumahsakit</h2>
    <form action="/dashboard/rumahsakit/store" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="dateInput">ID</label>
        <input type="text" class="form-control" name="id" id="dateInput" required>
    </div>

    <div class="form-group">
        <label for="dateInput">Nama Rumah Sakit</label>
        <input type="text" class="form-control" name="Nama_rs" id="dateInput" required>
    </div>

    <div class="form-group">
        <label for="dateInput">Alamat</label>
        <input type="text" class="form-control" name="Alamat" id="dateInput" required>
    </div>

    <div class="form-group">
        <label for="dateInput">Email</label>
        <input type="email" class="form-control" name="Email" id="dateInput" required>
    </div>

    <div class="form-group">
        <label for="dateInput">Telepon</label>
        <input type="number" class="form-control" name="Telepon" id="dateInput" required>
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
