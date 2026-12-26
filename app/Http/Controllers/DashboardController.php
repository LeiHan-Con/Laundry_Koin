<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOmzet = Order::where('status_pembayaran', 'lunas')->sum('total_harga');
        $totalPengeluaran = Expense::sum('nominal');
        $labaBersih = $totalOmzet - $totalPengeluaran;
        $orderAktif = Order::where('status_cucian', '!=', 'selesai')->count();

        return view('dashboard', compact('totalOmzet', 'totalPengeluaran', 'labaBersih', 'orderAktif'));
    }
}