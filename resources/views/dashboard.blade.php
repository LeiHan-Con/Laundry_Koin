@extends('layouts.app')
@section('title', 'Dashboard & Laporan Keuangan')

@section('content')
<h3 class="mb-4">Dashboard Ekonomi Laundry Koin</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-primary">
            <small class="text-muted">Total Omzet (Lunas)</small>
            <h4 class="text-primary mb-0">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-danger">
            <small class="text-muted">Total Pengeluaran</small>
            <h4 class="text-danger mb-0">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-success">
            <small class="text-muted">Estimasi Laba Bersih</small>
            <h4 class="{{ $labaBersih >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                Rp{{ number_format($labaBersih, 0, ',', '.') }}
            </h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-warning">
            <small class="text-muted">Cucian Aktif</small>
            <h4 class="mb-0">{{ $orderAktif }} Order</h4>
        </div>
    </div>
</div>
@endsection