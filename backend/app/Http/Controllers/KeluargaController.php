<?php

namespace App\Http\Controllers;

use App\Models\Keluarga;
use Illuminate\Http\Request;

class KeluargaController extends Controller
{
    // GET /api/keluarga
    public function index()
    {
        return response()->json(Keluarga::orderBy('kepala_keluarga')->get());
    }

    // POST /api/keluarga
    public function store(Request $request)
    {
        $request->validate([
            'no_kk'           => 'required|string|size:16|unique:keluarga,no_kk',
            'kepala_keluarga' => 'required|string|max:255',
            'alamat'          => 'required|string',
        ]);

        $keluarga = Keluarga::create($request->only('no_kk', 'kepala_keluarga', 'alamat'));
        return response()->json($keluarga, 201);
    }

    // GET /api/keluarga/{id}
    public function show($id)
    {
        return response()->json(Keluarga::findOrFail($id));
    }

    // PUT /api/keluarga/{id}
    public function update(Request $request, $id)
    {
        $keluarga = Keluarga::findOrFail($id);

        $request->validate([
            'no_kk'           => 'required|string|size:16|unique:keluarga,no_kk,' . $id,
            'kepala_keluarga' => 'required|string|max:255',
            'alamat'          => 'required|string',
        ]);

        $keluarga->update($request->only('no_kk', 'kepala_keluarga', 'alamat'));
        return response()->json($keluarga);
    }

    // DELETE /api/keluarga/{id}
    public function destroy($id)
    {
        $keluarga = Keluarga::findOrFail($id);

        $jumlah = $keluarga->penduduks()->count();
        if ($jumlah > 0) {
            return response()->json([
                'message' => "Tidak bisa dihapus, masih digunakan oleh {$jumlah} data penduduk",
            ], 422);
        }

        $keluarga->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
