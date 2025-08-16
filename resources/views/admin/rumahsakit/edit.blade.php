@extends('layouts.dashboard')
@section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
      <div class="container mt-1">
    <h2>Edit rumahsakit</h2>
    <form action="/dashboard/rumahsakit/{{$rumahsakit->id}}" enctype="multipart/form-data" method="POST">
            @csrf
            @method('PUT')
        <!-- Text Input -->
    <div class="form-group">
        <label for="name">ID</label>
        <input type="text" class="form-control" name="id" value="{{$rumahsakit->id}}" id="name" placeholder="" required>
    </div>

    <div class="form-group">
        <label for="dateInput">Nama Rumah Sakit</label>
        <input type="text" class="form-control" name="Nama_rs" value="{{$rumahsakit->Nama_rs}}" id="dateInput" required>
    </div>

    <div class="form-group">
        <label for="timeInputStart">Alamat</label>
        <input type="text" class="form-control" name="Alamat" value="{{$rumahsakit->Alamat}}" id="timeInputStart" required>
    </div>

     <div class="form-group">
        <label for="timeInputStart">Email</label>
        <input type="email" class="form-control" name="Email" value="{{$rumahsakit->Email}}" id="timeInputStart" required>
    </div>

    <div class="form-group">
        <label for="timeInputEnd">Telepon</label>
        <input type="number" class="form-control" name="Telepon" value="{{$rumahsakit->Telepon}}" id="timeInputEnd" required>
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