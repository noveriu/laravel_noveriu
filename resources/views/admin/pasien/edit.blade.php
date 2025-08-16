@extends('layouts.dashboard')
@section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
      <div class="container mt-1">
    <h2>Edit booking</h2>
    <form action="/dashboard/pasien/{{$pasien->id}}" enctype="multipart/form-data" method="POST">
            @csrf
            @method('PUT')
        <!-- Text Input -->
    <div class="form-group">
        <label for="name">ID</label>
        <input type="text" class="form-control" name="id" value="{{$pasien->id}}" id="name" placeholder="" required>
    </div>

    <div class="form-group">
        <label for="jenisSelect">ID Rumah Sakit</label>
        <select name="id_rs" class="form-control" id="jenisSelect">
            <option value="">Pilih Rumah Sakit</option>
            @foreach($rumahsakit_array as $rumahsakit)
                <option @if ($rumahsakit->id == $rumahsakit->id) selected @endif value="{{ $rumahsakit->id }}">{{ $rumahsakit->Nama_rs }}</option>
            @endforeach
        </select>
     </div>


    <div class="form-group">
        <label for="timeInputStart">Nama Pasien</label>
        <input type="text" class="form-control" name="Nama_pasien" value="{{$pasien->Nama_pasien}}" id="timeInputStart" required>
    </div>

    <div class="form-group">
        <label for="timeInputEnd">Alamat</label>
        <input type="text" class="form-control" name="Alamat" value="{{$pasien->Alamat}}" id="timeInputEnd" required>
    </div>

    <div class="form-group">
        <label for="location">No Telepon</label>
        <input type="text" class="form-control" name="No_telepon" value="{{$pasien->No_telepon}}" id="location" placeholder="" required>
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