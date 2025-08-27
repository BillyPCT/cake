<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menu;

class MenuController extends Controller
{
    // Menampilkan semua menu
    public function menu()
    {
        $data = menu::all(); 
        return view('menu.menu', compact('data'));
    }
    public function dashboard_menu()
    {
        $data = menu::all(); 
        return view('dashboard.dashboard_menu', compact('data'));
    }

    // Proses tambah menu
    public function tambahmenuproses(Request $request)
    {
        // Validasi input
        $request->validate([
            'namaproduk'     => 'required|string|max:255',
            'gambarproduk'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsiproduk' => 'nullable|string',
            'stok'           => 'required|integer|min:0',
            'status'         => 'required|in:Ready,Preorder',
        ]);

        // Upload gambar jika ada
        $gambar = null;
        if ($request->hasFile('gambarproduk')) {
            $gambar = $request->file('gambarproduk')->store('gambarproduk', 'public');
        }

        // Simpan ke database
        menu::create([
            'namaproduk'      => $request->namaproduk,
            'gambarproduk'    => $gambar,
            'deskripsiproduk' => $request->deskripsiproduk,
            'stok'            => $request->stok,
            'status'          => $request->status,
        ]);

        return redirect()->route('menu.menu')->with('success', 'Menu berhasil ditambahkan');
    }
}
