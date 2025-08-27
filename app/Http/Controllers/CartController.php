<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $cart = session()->get('cart', []);

        $id = $request->input('id');

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $request->input('quantity');
        } else {
            $cart[$id] = [
                "name" => $request->input('name'),
                "price" => $request->input('price'),
                "quantity" => $request->input('quantity'),
                "image" => $request->input('image')
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('dashboard_cart')->with('success', 'Item berhasil ditambahkan ke keranjang!');
    }

    public function viewCart()
    {
        return view('dashboard.dashboard_cart');
    }

    public function update(Request $request)
{
    $cart = session()->get('cart', []);
    $id = $request->input('id');
    $action = $request->input('action');

    if (isset($cart[$id])) {
        if ($action === 'increase') {
            $cart[$id]['quantity']++;
        } elseif ($action === 'decrease') {
            $cart[$id]['quantity']--;
            if ($cart[$id]['quantity'] < 1) {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);
    }

    return redirect()->back()->with('success', 'Jumlah diperbarui!');
}

public function remove($id)
{
    $cart = session()->get('cart', []);
    if (isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    return redirect()->back()->with('success', 'Item dihapus!');
}

    public function checkout()
    {
        $cart = session('cart', []);
        $user = auth()->user();

        // Validasi keranjang tidak kosong
        if (empty($cart)) {
            return redirect()->route('dashboard_cart')->with('error', 'Keranjang kosong!');
        }

        // Hitung total items dan harga
        $totalItems = array_sum(array_column($cart, 'quantity'));
        $totalPrice = array_reduce($cart, function ($carry, $item) {
            return $carry + ($item['quantity'] * $item['price']);
        }, 0);

        try {
            // Simpan ke database
            $order = Order::create([
                'customer_name' => $user->username,
                'items' => json_encode($cart),
                'total_items' => $totalItems,
                'total_price' => $totalPrice,
                'status' => 'pending'
            ]);

            // Hapus cart setelah checkout berhasil
            session()->forget('cart');

            // Redirect ke halaman pesanan dengan pesan sukses
            return redirect()->route('pesanan.index')->with('success', 'Checkout berhasil! Pesanan #' . $order->id . ' sedang diproses.');
        } catch (\Exception $e) {
            // Jika error, kembali ke cart dengan pesan error
            return redirect()->route('dashboard_cart')->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }
    }

public function index()
{
    if (auth()->user()->role === 'admin') {
        // Tampilkan view khusus admin
        return view('dashboard_admin');
    } else {
        // Tampilkan view customer
        return view('dashboard_cart');
    }
}


}
