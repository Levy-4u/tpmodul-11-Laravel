<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function simpanSession(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
        ]);

        $request->session()->put('nama', $request->nama);
        $request->session()->put('nim', $request->nim);

        return redirect('/hasil');
    }

    public function tampilHasil(Request $request)
    {
        $nama = $request->session()->get('nama', 'Belum ada data nama');
        $nim = $request->session()->get('nim', 'Belum ada data NIM');

        return view('hasil', [
            'nama' => $nama,
            'nim' => $nim
        ]);
    }
}
