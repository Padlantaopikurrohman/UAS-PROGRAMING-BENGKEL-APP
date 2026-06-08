@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <small class="text-muted">{{ now()->isoFormat('dddd, D MMMM Y') }}</small>
    </div>
    <a href="{{ route('work-orders.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="ti ti-plus"></i> Work Order Baru
    </a>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Pendapatan Hari Ini</div>
            <div class="stat-val">Rp {{ number_format($pendapatan_hari_ini, 0, ',', '.') }}</div>
            <small class="text-success"><i class="ti ti-trending-up"></i> Hari ini</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Work Order Aktif</div>
            <div class="stat-val">{{ $wo_aktif }}</div>
            <small class="text-warning"><i class="ti ti-clock"></i> Sedang berjalan</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Pelanggan Bulan Ini</div>
            <div class="stat-val">{{ $pelanggan_baru }}</div>
            <small class="text-info"><i class="ti ti-user-plus"></i> Bulan ini</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Stok Menipis</div>
            <div class="stat-val">{{ $stok_menipis }}</div>
            <small class="text-danger"><i class="ti ti-alert-triangle"></i> Perlu restock</small>
        </div>
    </div>
</div>

{{-- Tabel WO & Mekanik --}}
<div class="row g-3">
    <div class="col-md-8">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Work Order Terbaru</h6>
                <a href="{{ route('work-orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <table class="table table-sm table-hover">
                <thead style="font-size:12px;color:#6b7280">
                    <tr>
                        <th>No. WO</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Mekanik</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody style="font-size:13px">
                    @forelse($wo_terbaru as $wo)
                    <tr>
                        <td><a href="{{ route('work-orders.show', $wo) }}" class="text-primary fw-500">{{ $wo->no_wo }}</a></td>
                        <td>{{ $wo->customer->nama }}</td>
                        <td>{{ $wo->vehicle->merk }} {{ $wo->vehicle->model }}</td>
                        <td>{{ $wo->mechanic->nama }}</td>
                        <td><span class="badge-status-{{ $wo->status }}">{{ ucfirst($wo->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada work order</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="fw-bold mb-3">Mekanik Aktif</h6>
            @forelse($mekanik_aktif as $mekanik)
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:36px;height:36px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;color:#1a56db;font-weight:600;font-size:12px;flex-shrink:0">
                    {{ strtoupper(substr($mekanik->nama, 0, 2)) }}
                </div>
                <div class="flex-grow-1">
                    <div style="font-size:13px;font-weight:500">{{ $mekanik->nama }}</div>
                    <div style="font-size:11px;color:#6b7280">{{ $mekanik->wo_aktif }} order aktif</div>
                    <div style="height:4px;background:#e5e7eb;border-radius:2px;margin-top:4px">
                        <div style="height:100%;border-radius:2px;background:#1a56db;width:{{ min(($mekanik->wo_aktif / 5) * 100, 100) }}%"></div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-muted text-center py-2" style="font-size:13px">Belum ada mekanik</p>
            @endforelse
        </div>
    </div>
</div>

@endsection