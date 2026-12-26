<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $order->kode_transaksi }}</title>
</head>
<body onload="window.print()" style="font-family: monospace; max-width: 320px; margin: 20px auto; padding: 10px; border: 1px dashed #333;">
    <h3 style="text-align: center; margin: 0;">LAUNDRY KOIN</h3>
    <p style="text-align: center; font-size: 12px; margin: 4px 0 12px;">Struk Transaksi Pelanggan</p>
    <hr>
    <p style="font-size: 12px;">
        Kode: {{ $order->kode_transaksi }}<br>
        Pelanggan: {{ $order->pelanggan->nama ?? '-' }}<br>
        Masuk: {{ $order->tanggal_masuk->format('d/m/Y H:i') }}<br>
        Status: {{ strtoupper(str_replace('_', ' ', $order->status_cucian)) }}<br>
        Bayar: {{ strtoupper($order->metode_bayar) }} ({{ strtoupper(str_replace('_', ' ', $order->status_pembayaran)) }})
    </p>
    <hr>
    @foreach($order->details as $d)
        <p style="font-size: 12px;">
            {{ $d->service->nama_paket ?? '-' }}<br>
            {{ $d->jumlah }} x Rp{{ number_format($d->harga_satuan, 0, ',', '.') }} = Rp{{ number_format($d->subtotal, 0, ',', '.') }}
        </p>
    @endforeach
    <hr>
    <p style="font-size: 12px;">
        Subtotal: Rp{{ number_format($order->subtotal, 0, ',', '.') }}<br>
        Diskon: Rp{{ number_format($order->diskon, 0, ',', '.') }}<br>
        <strong>Total Bayar: Rp{{ number_format($order->total_harga, 0, ',', '.') }}</strong>
    </p>
    <hr>
    <p style="text-align: center; font-size: 11px;">Terima kasih telah menggunakan Laundry Koin!</p>
</body>
</html>