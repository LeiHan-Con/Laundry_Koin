@extends('layouts.app')
@section('title', 'Pengeluaran Operasional')

@section('content')
<h3 class="mb-3">Pengeluaran Operasional</h3>

<div class="card mb-4">
    <div class="card-header fw-bold">Catat Pengeluaran Baru</div>
    <div class="card-body">
        <form action="{{ route('expenses.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Judul Pengeluaran</label>
                <input type="text" name="judul" class="form-control" placeholder="Contoh: Beli Deterjen 5L" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nominal (Rp)</label>
                <input type="number" name="nominal" class="form-control" min="1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Simpan</button>
            </div>
            <div class="col-12">
                <label class="form-label">Catatan (Opsional)</label>
                <input type="text" name="catatan" class="form-control" placeholder="Keterangan tambahan">
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header fw-bold">Riwayat Pengeluaran</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Nominal</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $e)
                <tr>
                    <td>{{ $e->tanggal }}</td>
                    <td>{{ $e->judul }}</td>
                    <td>Rp{{ number_format($e->nominal, 0, ',', '.') }}</td>
                    <td>{{ $e->catatan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada catatan pengeluaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection