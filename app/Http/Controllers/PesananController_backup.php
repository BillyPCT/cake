<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Order;
use App\Models\menu;


class PesananController extends Controller
{
    public function customerOrders()
    {
        $user = auth()->user();
        $data = menu::all(); 

        $pesanans = Order::where('customer_name', $user->username)->latest()->get();

        return view('pesanan', compact('pesanans','data'));
    }

    public function edit($id)
    {        
        $data = menu::all($id); 

        $pesanan = Pesanan::findOrFail($id);
        return view('edit_pesanan', compact('pesanan','data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'produk' => 'required',
            'total_harga' => 'required|numeric',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update($request->all());

        return redirect()->route('admin.dashboard')->with('success', 'Pesanan diperbarui.');
    }

    public function destroy($id)
    {
        Pesanan::destroy($id);
        return redirect()->route('admin.dashboard')->with('success', 'Pesanan dihapus.');
    }
public function index()
{
    $pesanans = Order::latest()->get();
    $data = menu::all(); 

    return view('dashboard.dashboard_admin', compact('pesanans', 'data'));
}

public function store(Request $request)
{
    // logika checkout dari CartController bisa dipindah ke sini
}


}
