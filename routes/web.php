<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('home');
});
Route::view('/login', 'login');

Route::get('/register', function () {
    return view('register');
});

// ===== PAKET LAYANAN =====
Route::get('/paket', function (Request $request) {
    $paket = DB::table('services')->orderByDesc('id')->get();
    $editPaket = null;

    if ($request->has('edit')) {
        $editPaket = DB::table('services')->where('id', $request->query('edit'))->first();
    }

    return view('paket', [
        'paket' => $paket,
        'editPaket' => $editPaket,
    ]);
});

Route::post('/paket/simpan', function (Request $request) {
    $data = $request->validate([
        'nama_paket' => 'required|string|max:100',
        'harga'      => 'required|integer|min:0',
        'satuan'     => 'required|string|max:20',
        'estimasi'   => 'nullable|string|max:50',
    ]);

    DB::table('services')->insert([
        'nama_paket' => $data['nama_paket'],
        'harga'      => $data['harga'],
        'satuan'     => $data['satuan'],
        'estimasi'   => $data['estimasi'] ?? null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect('/paket')->with('success', 'Paket layanan berhasil ditambahkan.');
});

Route::post('/paket/update/{id}', function (Request $request, $id) {
    $data = $request->validate([
        'nama_paket' => 'required|string|max:100',
        'harga'      => 'required|integer|min:0',
        'satuan'     => 'required|string|max:20',
        'estimasi'   => 'nullable|string|max:50',
    ]);

    DB::table('services')->where('id', $id)->update([
        'nama_paket' => $data['nama_paket'],
        'harga'      => $data['harga'],
        'satuan'     => $data['satuan'],
        'estimasi'   => $data['estimasi'] ?? null,
        'updated_at' => now(),
    ]);

    return redirect('/paket')->with('success', 'Paket layanan berhasil diperbarui.');
});

Route::post('/paket/hapus/{id}', function ($id) {
    DB::table('services')->where('id', $id)->delete();
    return redirect('/paket')->with('success', 'Paket layanan berhasil dihapus.');
});

// ===== DATA PELANGGAN =====
Route::get('/pelanggan', function (Request $request) {
    $keyword = trim((string) $request->query('cari', ''));
    $query = DB::table('pelanggan')->orderByDesc('id');

    if ($keyword !== '') {
        $query->where(function ($q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
              ->orWhere('no_hp', 'like', "%{$keyword}%");
        });
    }

    $pelanggan = $query->get();
    $editPelanggan = null;

    if ($request->has('edit')) {
        $editPelanggan = DB::table('pelanggan')->where('id', $request->query('edit'))->first();
    }

    return view('pelanggan', [
        'pelanggan' => $pelanggan,
        'editPelanggan' => $editPelanggan,
        'keyword' => $keyword,
    ]);
});

Route::post('/pelanggan/simpan', function (Request $request) {
    $data = $request->validate([
        'nama'   => 'required|string|max:100',
        'no_hp'  => 'required|string|max:20',
        'alamat' => 'nullable|string',
    ]);

    DB::table('pelanggan')->insert([
        'nama'       => $data['nama'],
        'no_hp'      => $data['no_hp'],
        'alamat'     => $data['alamat'] ?? null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan.');
});

Route::post('/pelanggan/update/{id}', function (Request $request, $id) {
    $data = $request->validate([
        'nama'   => 'required|string|max:100',
        'no_hp'  => 'required|string|max:20',
        'alamat' => 'nullable|string',
    ]);

    DB::table('pelanggan')->where('id', $id)->update([
        'nama'       => $data['nama'],
        'no_hp'      => $data['no_hp'],
        'alamat'     => $data['alamat'] ?? null,
        'updated_at' => now(),
    ]);

    return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
});

Route::post('/pelanggan/hapus/{id}', function ($id) {
    DB::table('pelanggan')->where('id', $id)->delete();
    return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus.');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
Route::get('/orders/{order}/struk', [OrderController::class, 'struk'])->name('orders.struk');

Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');