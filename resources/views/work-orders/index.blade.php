@extends('layouts.app')

@section('content')
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title text-dark font-weight-bold">Work Orders (Daftar Antrean)</h2>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('work-orders.create') }}" class="btn btn-primary">
                <i class="ti ti-file-plus me-1"></i> Buat WO Baru
            </a>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success shadow-sm border-0 mb-3">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>No. WO</th>
                    <th>Tanggal Masuk</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Mekanik</th>
                    <th>Status</th>
                    <th>Total Biaya</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workOrders as $wo)
                <tr>
                    <td><span class="font-weight-bold text-dark">{{ $wo->no_wo }}</span></td>
                    <td>{{ date('d M Y', strtotime($wo->tanggal_masuk)) }}</td>
                    <td>{{ $wo->customer->nama }}</td>
                    <td><span class="badge bg-dark-lt">{{ $wo->vehicle->no_polisi }}</span> ({{ $wo->vehicle->model }})</td>
                    <td>{{ $wo->mechanic->nama }}</td>
                    <td>
                        @if($wo->status == 'menunggu')
                            <span class="badge bg-warning-lt">Menunggu</span>
                        @elseif($wo->status == 'proses')
                            <span class="badge bg-primary-lt">Proses</span>
                        @else
                            <span class="badge bg-success-lt">Selesai</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($wo->total_biaya, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('work-orders.edit', $wo->id) }}" class="btn btn-sm btn-light text-primary me-1" title="Update Status / Edit"><i class="ti ti-settings"></i> Update</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada antrean pengerjaan (Work Order) saat ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection