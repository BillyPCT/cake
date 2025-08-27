<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Order;
use App\Models\menu;


class OrderManagementController extends Controller
{
    // Untuk halaman admin - menampilkan semua pesanan
    public function index()
    {
        $pesanans = Order::latest()->get();
        $data = menu::all(); 
        return view('dashboard.dashboard_admin', compact('pesanans','data'));
    }

    // Untuk halaman customer - menampilkan pesanan customer yang login
    public function customerOrders()
    {
        $user = auth()->user();
        $data = menu::all(); 
        $pesanans = Order::where('customer_name', $user->username)->latest()->get();

        return view('customer-orders', compact('pesanans','data'));
    }

    // Update status pesanan (untuk admin)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    // Hapus pesanan (untuk admin)
    public function destroy($id)
    {
        try {
            Order::destroy($id);
            return redirect()->back()->with('success', 'Pesanan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus pesanan.');
        }
    }

    public function store(Request $request)
    {
        return redirect()->route('dashboard_cart')->with('error', 'Gunakan tombol checkout yang benar.');
    }
}
