<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Fungsi utama yang tampil secara default.
     */
    public function index()
    {
        return view('mahasiswa.index');
    }

    /**
     * Fungsi untuk pengambilan data JSON.
     */
    public function getData()
    {
        $mahasiswas = Mahasiswa::latest()->get(); // Mengambil data dari model Mahasiswa (DESC)
        return response()->json(['data' => $mahasiswas]); // Hasil dikirim dalam format JSON
    }

    /**
     * Fungsi untuk request pengiriman data ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim'  => 'required|unique:mahasiswas',
            'prodi'=> 'required',
        ]);

        Mahasiswa::create($request->all()); // Menyimpan data ke model Mahasiswa
        return response()->json(['message' => 'Data berhasil disimpan!']); // Respons sukses JSON
    }

    /**
     * Fungsi edit() - mengambil data berdasarkan ID.
     */
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id); // Menemukan data berdasarkan ID
        return response()->json($mahasiswa); // Mengembalikan data JSON
    }

    /**
     * Fungsi update() - memperbarui data berdasarkan ID.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim'  => 'required|unique:mahasiswas,nim,' . $id,
            'prodi'=> 'required',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($request->all()); // Update data di DB

        return response()->json(['message' => 'Data berhasil diperbarui!']); // Respons sukses JSON
    }

    /**
     * Fungsi destroy() - menghapus data berdasarkan ID.
     */
    public function destroy($id)
    {
        Mahasiswa::destroy($id); // Hapus data berdasarkan ID
        return response()->json(['message' => 'Data berhasil dihapus!']); // Respons sukses JSON
    }
}

