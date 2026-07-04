<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class PekerjaanController extends Controller
{
    // GET /api/pekerjaan
    public function index()
    {
        return response()->json(Pekerjaan::orderBy('nama')->get());
    }

    // POST /api/pekerjaan
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:pekerjaan,nama',
        ]);

        $pekerjaan = Pekerjaan::create($request->only('nama'));
        return response()->json($pekerjaan, 201);
    }

    // GET /api/pekerjaan/{id}
    public function show($id)
    {
        return response()->json(Pekerjaan::findOrFail($id));
    }

    // PUT /api/pekerjaan/{id}
    public function update(Request $request, $id)
    {
        $pekerjaan = Pekerjaan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255|unique:pekerjaan,nama,' . $id,
        ]);

        $pekerjaan->update($request->only('nama'));
        return response()->json($pekerjaan);
    }

    // DELETE /api/pekerjaan/{id}
    public function destroy($id)
    {
        $pekerjaan = Pekerjaan::findOrFail($id);

        $jumlah = $pekerjaan->penduduks()->count();
        if ($jumlah > 0) {
            return response()->json([
                'message' => "Tidak bisa dihapus, masih digunakan oleh {$jumlah} data penduduk",
            ], 422);
        }

        $pekerjaan->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
