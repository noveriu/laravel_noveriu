<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Rumahsakit;
use Illuminate\Support\Facades\DB;

class PasienController extends Controller
{
    // tampilkan daftar pasien
    public function index()
    {
        $pasien_array = DB::table('data_pasien')
            ->join('data_rs', 'data_rs.id', '=', 'data_pasien.id_rs')
            ->select('data_pasien.*', 'data_rs.Nama_Rumahsakit')
            ->get();

        return view('admin.pasien.index', compact('pasien_array'));
    }

    // index admin khusus
public function indexAdmin()
{
    $pasien_array = Pasien::all(); // ambil semua data pasien
    return view('admin.pasien.index', compact('pasien_array'));
}


    // buat halaman create pasien
    public function create()
    {
        $rumahsakit_array = Rumahsakit::all();
        return view('admin.pasien.create', compact('rumahsakit_array'));
    }

    // simpan pasien baru
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_rs' => 'required',
            'Nama_pasien' => 'required',
            'Alamat' => 'required',
            'No_telepon' => 'required',
        ]);

        Pasien::create($validatedData);

        return redirect('/dashboard/pasien')->with('success', 'Data Pasien berhasil dibuat!');
    }

    // tampilkan detail pasien
    public function show(string $id)
    {
        $pasien = Pasien::findOrFail($id);
        return view('admin.pasien.show', compact('pasien'));
    }

    // halaman edit pasien
    public function edit(string $id)
    {
        $rumahsakit_array = Rumahsakit::all();
        $pasien = Pasien::findOrFail($id);

        return view('admin.pasien.edit', compact('rumahsakit_array', 'pasien'));
    }

    // update pasien
    public function update(Request $request, string $id)
    {
        $formFields = $request->validate([
            'id_rs' => 'required',
            'Nama_pasien' => 'required',
            'Alamat' => 'required',
            'No_telepon' => 'required',
        ]);

        $pasien = Pasien::findOrFail($id);
        $pasien->update($formFields);

        return redirect('/dashboard/pasien')->with('success', 'Data Pasien berhasil diubah!');
    }

    // hapus pasien
    public function destroy(string $id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->delete();

        return redirect('/dashboard/pasien')->with('success', 'Data Pasien berhasil dihapus!');
    }
}
