<?php
namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    // Menampilkan semua data (Read)
    public function index()
    {
        $matkul = Matkul::all();
        return view('matkul.index', compact('matkul'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('matkul.create');
    }

    // Menyimpan data baru ke database (Create)
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:matkuls',
            'nama' => 'required',
            'jurusan' => 'required',
            'sks' => 'required|numeric',
        ]);

        Matkul::create($request->all()); // Memanfaatkan $guarded = [] di model 
        return redirect()->route('matkul.index');
    }

    // Menampilkan form edit data
    public function edit($id)
    {
        $matkul = Matkul::findOrFail($id);
        return view('matkul.edit', compact('matkul'));
    }

    // Memperbarui data di database (Update)
    public function update(Request $request, $id)
    {
        $matkul = Matkul::findOrFail($id);
        $matkul->update($request->all());
        return redirect()->route('matkul.index');
    }

    // Menghapus data (Delete)
    public function destroy($id)
    {
        $matkul = Matkul::findOrFail($id);
        $matkul->delete();
        return redirect()->route('matkul.index');
    }
}