<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function admin()
    {
        $pesanan = Pesanan::all();
        return view('dashboard_admin', compact('pesanan'));
    }

    public function customer()
    {
        return view('dashboard_cart');
    }
}
