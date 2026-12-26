@extends('layouts.app')
@section('title', 'Transaksi & Status Cucian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Transaksi & Pelacakan Status Cucian</h3>
</div>

{{-- Form Input Transaksi Baru --}}
<div class="card mb-4">
    <div class="card-header fw-bold">Input Transaksi Baru</div>
    <div class="card-body">
        <form action="{{ route('orders.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label class="form-label">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->no_hp }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Paket Layanan</label>
                <select name="service_id" class="form-select" required>
                    <option value="">-- Pilih Paket --</option>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}">{{ $s->nama_paket }} - Rp{{ number_format($s->harga, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Jumlah Siklus</label>
                <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                <small class="text-muted">≥ 3 siklus: diskon 10%</small>
            </div>
            <div class="col-md-2">
                <label class="form-label">Metode Bayar</label>
                <select name="metode_bayar" class="form-select" required>
                    <option value="tunai">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status Bayar</label>
                <select name="status_pembayaran" class="form-select" required>
                    <option value="belum_lunas">Belum Lunas</option>
                    <option value="lunas">Lunas</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Daftar Transaksi & Update Status --}}
<div class="card">
    <div class="card-header fw-bold">Daftar Transaksi & Pelacakan Status</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Paket & Qty</th>
                    <th>Diskon</th>
                    <th>Total Bayar</th>
                    <th>Update Status Cucian & Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><strong>{{ $order->kode_transaksi }}</strong></td>
                    <td>{{ $order->pelanggan->nama ?? '-' }}</td>
                    <td>
                        @foreach($order->details as $d)
                            {{ $d->service->nama_paket ?? '-' }} ({{ $d->jumlah }}x)
                        @endforeach
                    </td>
                    <td>Rp{{ number_format($order->diskon, 0, ',', '.') }}</td>
                    <td><strong>Rp{{ number_format($order->total_harga, 0, ',', '.') }}</strong></td>
                    <td>
                        <form action="{{ route('orders.status', $order->id) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <select name="status_cucian" class="form-select form-select-sm">
                                @foreach(['antre', 'dicuci', 'disetrika', 'siap_ambil', 'selesai'] as $st)
                                    <option value="{{ $st }}" {{ $order->status_cucian === $st ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $st)) }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="status_pembayaran" class="form-select form-select-sm">
                                <option value="belum_lunas" {{ $order->status_pembayaran === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                <option value="lunas" {{ $order->status_pembayaran === 'lunas' ? 'selected' : '' }}>Lunas</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-success">Update</button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('orders.struk', $order->id) }}" target="_blank" class="btn btn-sm btn-outline-dark">Cetak Struk</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection