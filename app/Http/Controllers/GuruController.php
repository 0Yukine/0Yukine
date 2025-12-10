<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        return Guru::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_guru' => 'required',
            'mapel' => 'required',
            'no_hp' => 'required'
        ]);

        return Guru::create($request->all());
    }

    public function show(Guru $guru)
    {
        return $guru;
    }

    public function update(Request $request, Guru $guru)
    {
        $guru->update($request->all());
        return $guru;
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();
        return ['message' => 'deleted'];
    }
}
