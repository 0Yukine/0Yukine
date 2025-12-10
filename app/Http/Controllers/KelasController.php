<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        return Kelas::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required'
        ]);

        return Kelas::create($request->all());
    }

    public function show(Kelas $kela)
    {
        return $kela;
    }

    public function update(Request $request, Kelas $kela)
    {
        $kela->update($request->all());
        return $kela;
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return ['message' => 'deleted'];
    }
}
