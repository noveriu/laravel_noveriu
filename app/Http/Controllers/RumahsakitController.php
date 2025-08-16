<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rumahsakit;

class RumahsakitController extends Controller
{
    public function indexAdmin()
    {
       $rumahsakit_array = Rumahsakit::all();

       return view('admin.rumahsakit.index')
       ->with('rumahsakit_array', $rumahsakit_array);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.rumahsakit.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'id' => 'required',
            'Nama_rs' => 'required',
            'Alamat' => 'required',
            'Email' => 'required',
            'Telepon' => 'required',
            ]);

        // Proses file foto
        

        // Simpan data ke database
        rumahsakit::create($validatedData);
        return redirect('/dashboard/rumahsakit')->with('success', 'Data Rumah Sakit berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rumahsakit = Rumahsakit::find($id);

        return $rumahsakit;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rumahsakit = Rumahsakit::find($id);    

        return view('admin.rumahsakit.edit')
       ->with('rumahsakit', $rumahsakit);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $formFields = $request->validate([
            'id' => 'required',
            'Nama_rs' => 'required',
            'Alamat' => 'required',
            'Email' => 'required',
            'Telepon' => 'required',
            
               ]);

            // if ($request->hasFile('gambar')) {
            //     $formFields['gambar'] = $request->file('gambar')->store('gambar_materi', 'public');
            // }

            $rumahsakit = Rumahsakit::findOrFail($id);
            $rumahsakit->update($formFields);

            return redirect('/dashboard/rumahsakit')
            ->with('success', 'Data Rumah Sakit berhasil diubah!');
        } catch (\Throwable $th) {
            throw $th;
            return redirect('/dashboard/rumahsakit')
            ->with('error', 'Data Rumah Sakit gagal diubah!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        try {
            $rumahsakit = Rumahsakit::find($request->id);

            $rumahsakit->delete();

            return redirect('/dashboard/rumahsakit')
            ->with('success', 'Data Rumah Sakit berhasil dihapus!');
        } catch (\Throwable $th) {
            throw $th;
            return redirect('/dashboard/rumahsakit')
            ->with('error', 'Data Rumah Sakit gagal dihapus!');
        }
    }
}


