<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        return Siswa::with('kelas')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        $siswa = Siswa::create($request->all());

        return response()->json($siswa, 201);
    }

    public function show($id)
    {
        return Siswa::with('kelas')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        $siswa->update($request->all());

        return response()->json($siswa, 200);
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return response()->json(['message' => 'deleted']);
    }
}
