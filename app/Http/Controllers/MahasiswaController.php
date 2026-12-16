<?php
namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $datas = Mahasiswa::all();
        return view('mahasiswa', compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|numeric|unique:mahasiswas,nim',
            'prodi' => 'required|string|max:255',
            'email' => 'required|email|unique:mahasiswas,email',
            'nohp' => 'required|string|max:20',
            'foto' => 'nullable|string|max:255',
        ]);

        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'email' => $request->email,
            'nohp' => $request->nohp,
            'foto' => $request->foto,
        ]);

        return redirect('/datamahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function getMahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);
        
        return view('tampilmahasiswa', compact('data'));
    }

    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('datamahasiswa')->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    public function deletedata($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect()->route('datamahasiswa')->with('success', 'Data mahasiswa berhasil dihapus!');

    }
}
