<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Pelanggan;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['pelanggan', 'details.service'])->latest()->get();
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $services = Service::orderBy('id')->get();

        return view('orders.index', compact('orders', 'pelanggans', 'services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'service_id' => 'required|exists:services,id',
            'jumlah' => 'required|integer|min:1',
            'metode_bayar' => 'required|in:tunai,qris,transfer',
            'status_pembayaran' => 'required|in:belum_lunas,lunas',
        ]);

        DB::transaction(function () use ($data) {
            $service = Service::findOrFail($data['service_id']);
            $subtotal = $service->harga * $data['jumlah'];
            // Rule transaksi: diskon 10% jika jumlah siklus >= 3
            $diskon = $data['jumlah'] >= 3 ? $subtotal * 0.10 : 0;
            $totalHarga = $subtotal - $diskon;

            $order = Order::create([
                'kode_transaksi' => 'LK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'pelanggan_id' => $data['pelanggan_id'],
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'total_harga' => $totalHarga,
                'metode_bayar' => $data['metode_bayar'],
                'status_pembayaran' => $data['status_pembayaran'],
                'status_cucian' => 'antre',
                'tanggal_masuk' => now(),
                'estimasi_selesai' => now()->addHours($service->estimasi_jam),
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'service_id' => $service->id,
                'jumlah' => $data['jumlah'],
                'harga_satuan' => $service->harga,
                'subtotal' => $subtotal,
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status_cucian' => 'required|in:antre,dicuci,disetrika,siap_ambil,selesai',
            'status_pembayaran' => 'required|in:belum_lunas,lunas',
        ]);
        

        $order->update($data);

        return back()->with('success', 'Status cucian & pembayaran diperbarui.');
    }

    public function struk(Order $order)
    {
        $order->load(['pelanggan', 'details.service']);

        return view('orders.struk', compact('order'));
    }
}