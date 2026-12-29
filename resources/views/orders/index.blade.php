<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi - Laundry Koin</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      margin: 0;
      background: #eef3f8;
      color: #13294b;
    }
    .navbar {
      background: #13294b;
      padding: 14px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }
    .brand {
      color: white;
      font-size: 20px;
      font-weight: 700;
      text-decoration: none;
    }
    .nav-links {
      display: flex;
      gap: 10px;
      align-items: center;
      flex-wrap: wrap;
    }
    .nav-links a {
      color: #dbe4f0;
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
    }
    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.active { background: #1e90e8; color: white; }

    .container {
      max-width: 1120px;
      margin: 28px auto;
      padding: 0 20px;
    }
    .card {
      background: white;
      border-radius: 14px;
      padding: 24px;
      margin-bottom: 22px;
      box-shadow: 0 8px 24px rgba(19,41,75,0.08);
    }
    h2 { margin: 0 0 16px; font-size: 19px; color: #13294b; }

    .alert {
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 18px;
      font-size: 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
      gap: 14px;
    }
    label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155; }
    input, select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #a9bfd6;
      border-radius: 8px;
      font-size: 14px;
      background: white;
    }
    .hint { font-size: 12px; color: #64748b; margin-top: 4px; display: block; }
    .form-actions { margin-top: 16px; display: flex; gap: 10px; align-items: center; }

    .btn {
      border: 0;
      padding: 10px 18px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }
    .btn-primary { background: #1e90e8; color: white; }
    .btn-primary:hover { background: #1677c5; }
    .btn-dark { background: #13294b; color: white; padding: 7px 12px; font-size: 13px; border-radius: 6px; }
    .btn-success { background: #16a34a; color: white; padding: 6px 12px; font-size: 13px; border-radius: 6px; }

    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
    th { background: #f8fafc; color: #475569; font-weight: 600; white-space: nowrap; }
    .status-form { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
    .status-form select { width: auto; padding: 6px 8px; font-size: 13px; }
    .aksi { display: flex; gap: 6px; align-items: center; white-space: nowrap; }
    .empty { text-align: center; color: #64748f; padding: 24px 0; }
  </style>
</head>
<body>
  <nav class="navbar">
    <a href="{{ url('/paket') }}" class="brand">Laundry Koin</a>
    <div class="nav-links">
      <a href="{{ url('/paket') }}">Paket Layanan</a>
      <a href="{{ url('/pelanggan') }}">Data Pelanggan</a>
      <a href="{{ url('/orders') }}" class="active">Transaksi</a>
      <a href="{{ url('/login') }}">Keluar</a>
    </div>
  </nav>

  <div class="container">
    @if (session('success'))
      <div class="alert alert-success">
        <span>{{ session('success') }}</span>
        @if (session('last_order_id'))
          <a href="{{ route('orders.struk', session('last_order_id')) }}" target="_blank" class="btn-dark">
            Cetak Struk Terakhir
          </a>
        @endif
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-error">
        <div>
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      </div>
    @endif

    <div class="card">
      <h2>Input Transaksi Baru</h2>
      <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="form-grid">
          <div>
            <label for="pelanggan_id">Pelanggan</label>
            <select id="pelanggan_id" name="pelanggan_id" required>
              <option value="">-- Pilih Pelanggan --</option>
              @foreach ($pelanggans as $p)
                <option value="{{ $p->id }}" @selected(old('pelanggan_id') == $p->id)>{{ $p->nama }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="service_id">Paket Layanan</label>
            <select id="service_id" name="service_id" required>
              <option value="">-- Pilih Paket --</option>
              @foreach ($services as $s)
                <option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>
                  {{ $s->nama_paket }} - Rp {{ number_format($s->harga, 0, ',', '.') }} / {{ $s->satuan ?? 'koin' }}
                </option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="jumlah">Jumlah Siklus</label>
            <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
            <small class="hint">&ge; 3 siklus: diskon 10%</small>
          </div>
          <div>
            <label for="metode_bayar">Metode Bayar</label>
            <select id="metode_bayar" name="metode_bayar">
              <option value="Tunai" @selected(old('metode_bayar') === 'Tunai')>Tunai</option>
              <option value="QRIS" @selected(old('metode_bayar') === 'QRIS')>QRIS</option>
              <option value="Transfer" @selected(old('metode_bayar') === 'Transfer')>Transfer</option>
            </select>
          </div>
          <div>
            <label for="status_bayar">Status Bayar</label>
            <select id="status_bayar" name="status_bayar" required>
              <option value="belum_lunas" @selected(old('status_bayar') === 'belum_lunas')>Belum Lunas</option>
              <option value="lunas" @selected(old('status_bayar') === 'lunas')>Lunas</option>
            </select>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
        </div>
      </form>
    </div>

    <div class="card">
      <h2>Daftar Transaksi &amp; Pelacakan Status</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kode</th>
              <th>Pelanggan</th>
              <th>Paket &amp; Qty</th>
              <th>Diskon</th>
              <th>Total Bayar</th>
              <th>Update Status Cucian &amp; Bayar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
              @php $detail = $order->details->first(); @endphp
              <tr>
                <td>{{ $order->kode_transaksi }}</td>
                <td>{{ $order->pelanggan->nama ?? '-' }}</td>
                <td>
                  {{ $detail->service->nama_paket ?? '-' }}
                  @if ($detail)
                    ({{ $detail->jumlah }})
                  @endif
                </td>
                <td>Rp {{ number_format($order->diskon, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td>
                  <form action="{{ route('orders.status', $order->id) }}" method="POST" class="status-form">
                    @csrf
                    @method('PATCH')
                    <select name="status_cucian">
                      @foreach (['antre', 'proses', 'selesai', 'diambil'] as $st)
                        <option value="{{ $st }}" @selected($order->status_cucian === $st)>{{ ucfirst($st) }}</option>
                      @endforeach
                    </select>
                    <select name="status_bayar">
                      <option value="belum_lunas" @selected($order->status_bayar === 'belum_lunas')>Belum Lunas</option>
                      <option value="lunas" @selected($order->status_bayar === 'lunas')>Lunas</option>
                    </select>
                    <button type="submit" class="btn-success">Update</button>
                  </form>
                </td>
                <td>
                  <div class="aksi">
                    <a href="{{ route('orders.struk', $order->id) }}" target="_blank" class="btn-dark">
                      Cetak Struk
                    </a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="empty">Belum ada transaksi.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>