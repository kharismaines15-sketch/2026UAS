<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendudukController extends Controller
{
    // GET /api/penduduk?page=1
    public function index()
    {
        $data = Penduduk::with(['pekerjaan', 'keluarga'])->orderBy('created_at', 'desc')->paginate(10);
        return response()->json($data);
    }

    // POST /api/penduduk
    public function store(Request $request)
    {
        $request->validate([
            'nik'           => 'required|string|size:16|unique:penduduk,nik',
            'nama'          => 'required|string|max:100',
            'tempat_lahir'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required|string',
            'agama'         => 'required|string|max:50',
            'pekerjaan_id'  => 'required|exists:pekerjaan,id',
            'keluarga_id'   => 'required|exists:keluarga,id',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_penduduk', 'public');
        }

        $penduduk = Penduduk::create($data);
        return response()->json($penduduk->load(['pekerjaan', 'keluarga']), 201);
    }

    // GET /api/penduduk/{id}
    public function show($id)
    {
        $penduduk = Penduduk::with(['pekerjaan', 'keluarga'])->findOrFail($id);
        return response()->json($penduduk);
    }

    // POST /api/penduduk/{id}?_method=PUT (multipart workaround)
    public function update(Request $request, $id)
    {
        $penduduk = Penduduk::findOrFail($id);

        $request->validate([
            'nik'           => 'required|string|size:16|unique:penduduk,nik,' . $id,
            'nama'          => 'required|string|max:100',
            'tempat_lahir'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required|string',
            'agama'         => 'required|string|max:50',
            'pekerjaan_id'  => 'required|exists:pekerjaan,id',
            'keluarga_id'   => 'required|exists:keluarga,id',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            if ($penduduk->foto) {
                Storage::disk('public')->delete($penduduk->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_penduduk', 'public');
        }

        $penduduk->update($data);
        return response()->json($penduduk->load(['pekerjaan', 'keluarga']));
    }

    // PATCH /api/penduduk/{id}/toggle-status
    public function toggleStatus($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        $penduduk->status = $penduduk->status === 'active' ? 'nonactive' : 'active';
        $penduduk->save();
        return response()->json($penduduk);
    }

    // DELETE /api/penduduk/{id}
    public function destroy($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        if ($penduduk->foto) {
            Storage::disk('public')->delete($penduduk->foto);
        }
        $penduduk->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
